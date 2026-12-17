<?php
namespace App\Models;

use App\Libraries\Split;
use DomainException;

class ExpenseGroup extends \CodeIgniter\Model
{
    use Sharing, Categories;
    protected $table = 'expense_groups';
    public array $members = [];
    public array $roles;
    public bool $admin;
    public int $me;

    public function __construct(public int $group, int $user)
    {
        parent::__construct();
        $rows = $this->db->query('SELECT m.id,m.user_id,m.role,m.active,u.name FROM group_members m JOIN users u ON u.id=m.user_id WHERE m.group_id=? ORDER BY m.id', [$group])->getResultArray();
        $this->members = array_column($rows, 'name', 'id');
        $this->roles = array_column($rows, 'role', 'id');
        $self = array_column($rows, null, 'user_id')[$user] ?? throw new DomainException('Pilih grup yang kamu ikuti.');
        $this->allow((bool)$self['active']);
        foreach ($rows as $row) {
            $id=$row['id'];
            if (count(array_keys(array_column($rows,'name'),$row['name']))>1) $this->members[$id].=' #'.$id;
            if ($row['active']) $this->active[$id]=$this->members[$id];
        }
        $this->archived=(bool)$this->find($group)['archived'];
        $this->me = $self['id'];
        $this->admin = $self['role'] === 'admin';
    }

    public function scoped(string $table)
    {
        return $this->db->table($table)->where('group_id', $this->group);
    }

    private function allow(bool $ok): void
    {
        if (!$ok) throw new DomainException('Aksi tidak diizinkan atau data sudah berubah.');
    }

    public function updateData(string $action, array $data): void
    {
        $id = (int) ($data['id'] ?? 0);
        if ($this->archived && $action!=='restore') throw new DomainException('Grup diarsipkan.');
        if (in_array($action,['transfer','theme','leave','remove','archive','restore'],true)) {
            $this->manage($action,$id,$data);
            return;
        }
        if (in_array($action,['submit','net','verify','cancel','reject'],true)) {
            $this->payment($action,$id,$data);
            return;
        }
        if (in_array($action,['categoryCreate','categoryUpdate','categoryDelete'],true)) {
            $this->changeCategory($action,$id,$data);
            return;
        }
        $field = static function ($key) use ($data) {
            $value = trim((string) ($data[$key] ?? ''));
            if ($value === '' || mb_strlen($value) > 80) throw new DomainException('Isi setiap kolom dengan 1–80 karakter.');
            return $value;
        };
        $member = function ($id) {
            $this->allow(isset($this->active[$id]));
            return (int) $id;
        };
        $date = static function () use ($field) {
            $v = $field('date');
            $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $v);
            if (!$parsed || $parsed->format('Y-m-d') !== $v || $v < '1000-01-01') throw new DomainException('Tanggal tidak valid.');
            return $v;
        };
        $base = ['group_id'=>$this->group];
        if ($action === 'rename' || $action === 'rotate') {
            $this->allow($this->admin);
            $this->db->table('expense_groups')->where('id',$this->group)->update(
                $action === 'rename' ? ['name'=>$field('name')] : ['invite_code'=>strtoupper(bin2hex(random_bytes(6)))]
            );
            return;
        }
        if ($action === 'add') {
            $this->allow($this->admin);
            $email = strtolower(trim($data['email'] ?? ''));
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new DomainException('Masukkan email yang valid.');
            }
            $account = $this->db->table('users')->where('email', $email)->get()->getRowArray();
            if (!$account) {
                throw new DomainException('Akun belum terdaftar. Bagikan kode grup agar temanmu bisa bergabung setelah mendaftar.');
            }
            $key = $base + ['user_id' => $account['id']];
            if ($this->db->table('group_members')->where($key+['active'=>1])->countAllResults()) {
                throw new DomainException('Pengguna ini sudah menjadi anggota grup.');
            }
            $this->db->query("INSERT INTO group_members(group_id,user_id,role) VALUES (?,?,'user') ON DUPLICATE KEY UPDATE active=1",array_values($key));
            $this->logEvent('menambahkan '.$account['name']);
            return;
        }
        $this->allow(in_array($action, ['edit','delete'], true) && $field('module') === 'expenses');
        $table = 'expenses';
        $target = $this->scoped($table)->where('id', $id);
        $row = $id ? $this->scoped($table)->where('id', $id)->get()->getRowArray() : null;
        $this->allow(!$id || $row);
        if ($row) {
            $this->allow($this->admin || $row['created_by']==$this->me);
            $shares = $this->db->table('expense_shares')->where('expense_id',$id);
            if ($shares->whereIn('status',['Menunggu','Lunas'])->countAllResults()) {
                throw new DomainException('Pengeluaran terkunci karena sudah ada konfirmasi pembayaran.');
            }
            $this->db->table('expense_shares')->where('expense_id',$id)->delete();
        }
        if ($action==='delete') {
            $this->allow((bool)$row);
            $target->delete();
            $this->logEvent('menghapus '.$row['title']);
            return;
        }
        $amount = filter_var($field('amount'), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>999999999999]]);
        if (!$amount) throw new DomainException('Masukkan nominal rupiah bulat positif.');
        [$parts,$valuesByUser] = \App\Libraries\Allocation::calculate($amount,array_map($member,$data['participants'] ?? []),$data);
        $this->logEvent(($id?'mengubah ':'mencatat ').$field('title').' · Rp'.number_format($amount,0,',','.'));
        $cat = $field('category');
        $category = $this->scoped('expense_categories')->where('name',$cat)->get()->getRowArray();
        if (!$category) throw new DomainException('Pilih kategori yang tersedia di grup ini.');
        $values = ['mode'=>$data['mode']??'equal','breakdown'=>json_encode($valuesByUser,JSON_THROW_ON_ERROR),'category_id'=>$category['id'],'title'=>$field('title'),'amount'=>$amount,
            'paid_by'=>$member($field('member')),'expense_date'=>$date(),'created_by'=>$row['created_by'] ?? $this->me];
        if ($id) $target->update($values);
        else {
            $this->db->table($table)->insert($base+$values);
            $id = $this->db->insertID();
        }
        foreach ($parts as $person=>$part) {
            $this->db->table('expense_shares')->insert(['expense_id'=>$id,'member_id'=>$person,'amount'=>$part,
                'status'=>$person==$values['paid_by']?'Sendiri':'Belum']);
        }
    }

    public function overview(array $filter, bool $report): array
    {
        $query = $this->db->table('expenses e')->select('e.*, c.name category, c.icon, c.color')
            ->join('expense_categories c','c.id=e.category_id')->where('e.group_id',$this->group);
        foreach (['from'=>'e.expense_date >=','to'=>'e.expense_date <=','category'=>'c.name','payer'=>'e.paid_by'] as $key=>$column) {
            if (!empty($filter[$key])) $query->where($column,(string)$filter[$key]);
        }
        if (!empty($filter['q'])) $query->like('e.title',(string)$filter['q']);
        $expenses = array_column($query->orderBy('expense_date DESC,e.id DESC')->get()->getResultArray(),null,'id');
        $shares = $chart = $locked = [];
        $debt = $credit = $pending = 0;
        $outstanding = [];
        if ($expenses) {
            $list = $this->db->table('expense_shares')->whereIn('expense_id',array_keys($expenses))->get()->getResultArray();
            foreach ($list as $s) {
                $id = $s['expense_id'];
                $mine = $s['member_id']==$this->me;
                if (in_array($s['status'], ['Menunggu','Belum'], true)) {
                    if ($mine) $debt += $s['amount'];
                    if ($expenses[$id]['paid_by'] == $this->me) $credit += $s['amount'];
                    
                    $outstanding[$id] = true;
                }
                if (in_array($s['status'],['Menunggu','Lunas'])) $locked[$id]=true;
                if (!$report || $this->admin || $mine) $shares[$id][$s['member_id']]=$s;
            }
        }
        if ($report && !$this->admin) {
            $expenses = array_intersect_key($expenses,$shares);
            foreach ($expenses as $id=>$_) $expenses[$id]['amount']=$shares[$id][$this->me]['amount'];
        }
        foreach ($expenses as $e) $chart[$e['category']]=($chart[$e['category']] ?? 0)+$e['amount'];
        $payments = $this->scoped('payments')->select('id,sender,receiver,amount,method,paid,note,status,reason,proof IS NOT NULL AS attachment',false)->orderBy('id DESC')->get()->getResultArray();
        $payments = array_filter($payments,fn($p)=>$p['sender']==$this->me || $p['receiver']==$this->me);
        foreach ($payments as $p) if ($p['receiver']==$this->me && $p['status']==='Menunggu') $pending++;
        $pairs = $this->pairs();
        $monthly = [];
        $balances = array_fill_keys(array_keys($this->members),0);
        foreach ($expenses as $id=>$e) {
            $month=substr($e['expense_date'],0,7);
            $monthly[$month]=($monthly[$month]??0)+$e['amount'];
            foreach ($shares[$id] as $mid=>$part) if (in_array($part['status'],['Belum','Menunggu'])) {
                $balances[$mid]-=$part['amount'];
                $balances[$e['paid_by']]+=$part['amount'];
            }
        }
        $total = array_sum($chart);
        $categories = array_column($this->scoped('expense_categories')->orderBy('name')->get()->getResultArray(),'name');
        return compact('pairs','payments','balances','monthly','expenses','shares','locked','chart','total','debt','credit','pending','outstanding','categories');
    }
}