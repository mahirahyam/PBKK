<?php
namespace App\Models;
use DomainException;

trait Sharing
{
    public array $active = [];
    public bool $archived;

    public function logEvent(string $message): void
    {
        $this->db->table('activity')->insert(['group_id'=>$this->group,'actor'=>$this->me,'message'=>$message]);
    }

    public function pairs(): array
    {
        $rows = $this->db->query("SELECT s.id,s.member_id,s.amount,e.paid_by FROM expense_shares s JOIN expenses e ON e.id=s.expense_id WHERE e.group_id=? AND s.status='Belum' AND (s.member_id=? OR e.paid_by=?) ORDER BY s.id",[$this->group,$this->me,$this->me])->getResultArray();
        $pairs = [];
        foreach ($rows as $r) {
            $owe = $r['member_id']==$this->me;
            $other = $owe ? $r['paid_by'] : $r['member_id'];
            $pairs[$other]['ids'][] = $r['id'];
            $pairs[$other]['amount'] = ($pairs[$other]['amount']??0)+($owe?1:-1)*$r['amount'];
        }
        foreach ($pairs as &$pair) $pair['token']=hash('sha256',implode(',',$pair['ids']).':'.$pair['amount']);
        return $pairs;
    }

    private function payment($action,$id,$d)
    {
        $shares=$this->db->table('expense_shares');
        $payments=$this->db->table('payments');
        if (in_array($action,['submit','net'],true)) {
            if ($action==='net') {
                $pair=$this->pairs()[$id]??null;
                $this->allow($pair && $pair['amount']>=0 && $pair['token']===($d['token']??''));
                $ids=$pair['ids'];
                $amount=$pair['amount'];
                $receiver=$id;
            } else {
                $row=$this->db->query("SELECT s.*,e.paid_by FROM expense_shares s JOIN expenses e ON e.id=s.expense_id WHERE s.id=? AND e.group_id=? AND s.status='Belum'",[$id,$this->group])->getRowArray();
                $this->allow($row && $row['member_id']==$this->me);
                $ids=[$id];
                $amount=$row['amount'];
                $receiver=$row['paid_by'];
            }
            $method=$d['method']??'Tunai';
            $paid=$d['paid']??date('Y-m-d');
            $note=trim($d['note']??'');
            $proof=$d['image']??null;
            $this->allow(in_array($method,['Tunai','Transfer','E-wallet'],true) && mb_strlen($note)<=240);
            if (!preg_match('/^\d{4}-\d\d-\d\d$/',$paid) || $paid<'1000-01-01' || $paid>date('Y-m-d') || date('Y-m-d',strtotime($paid))!==$paid) throw new DomainException('Tanggal pembayaran tidak valid.');
            $payments->insert(compact('receiver','amount','method','paid','note','proof')+['group_id'=>$this->group,'sender'=>$this->me,'status'=>'Menunggu']);
            $pid=$this->db->insertID();
            $shares->whereIn('id',$ids)->where('status','Belum')->update(['status'=>'Menunggu','payment_id'=>$pid]);
            $this->allow($this->db->affectedRows()===count($ids));
            $this->logEvent('mengajukan pembayaran Rp'.number_format($amount,0,',','.').' kepada '.$this->members[$receiver]);
            return;
        }
        $p=$this->scoped('payments')->where(['id'=>$id,'status'=>'Menunggu'])->get()->getRowArray();
        $this->allow($p && $this->me==($action==='cancel'?$p['sender']:$p['receiver']));
        $status=['verify'=>'Lunas','cancel'=>'Dibatalkan','reject'=>'Ditolak'][$action];
        $reason=trim($d['reason']??'');
        if (($action==='reject' && $reason==='') || mb_strlen($reason)>240) throw new DomainException('Masukkan alasan penolakan (maksimal 240 karakter).');
        $payments->where('id',$id)->update(compact('status','reason'));
        // Keep imported confirmation rows consistent with the new payment state.
        $legacy=$this->db->table('settlements')->whereIn('share_id',
            $this->db->table('expense_shares')->select('id')->where('payment_id',$id));
        if ($action==='verify') $legacy->update(['status'=>'Lunas','verified_by'=>$this->me,'verified_at'=>date('Y-m-d H:i:s')]);
        else $legacy->delete();
        $shares->where('payment_id',$id)->update($action==='verify'?['status'=>'Lunas']:['status'=>'Belum','payment_id'=>null]);
        $this->logEvent('memperbarui pembayaran #'.$id.' · '.$status);
    }

    private function manage($action,$id,$d)
    {
        $this->allow($this->admin || $action==='leave');
        $table=$this->db->table('expense_groups')->where('id',$this->group);
        if ($action==='transfer') {
            $this->allow(isset($this->active[$id]) && $id!==$this->me);
            $this->scoped('group_members')->where('id',$id)->update(['role'=>'admin']);
            $this->scoped('group_members')->where('id',$this->me)->update(['role'=>'user']);
            $this->logEvent('menyerahkan peran Admin kepada '.$this->members[$id]);
        } elseif ($action==='theme') {
            $color=$d['color'];
            $icon=$d['icon'];
            $this->allow(preg_match('/^#[a-f0-9]{6}$/i',$color) && mb_strlen($icon)<=5);
            $table->update(compact('color','icon'));
        } elseif ($action==='archive' || $action==='restore') {
            if ($this->outstandingCount()) throw new DomainException('Selesaikan semua pembayaran sebelum mengarsipkan grup.');
            $table->update(['archived'=>(int)($action==='archive')]);
        } else {
            if ($action==='leave') $id=$this->me;
            if (($this->roles[$id]??'')!=='user') throw new DomainException('Alihkan peran Admin terlebih dahulu.');
            if ($this->outstandingCount($id)) throw new DomainException('Anggota masih memiliki utang atau piutang.');
            $this->scoped('group_members')->where('id',$id)->update(['active'=>0]);
            $this->logEvent('memperbarui keanggotaan · '.$this->members[$id].' keluar');
        }
    }

    private function outstandingCount(int $id=0): int
    {
        return $this->db->query("SELECT COUNT(*) n FROM expense_shares s JOIN expenses e ON e.id=s.expense_id WHERE e.group_id=? AND s.status IN ('Belum','Menunggu') AND (?=0 OR s.member_id=? OR e.paid_by=?)",[$this->group,$id,$id,$id])->getRow()->n;
    }
}