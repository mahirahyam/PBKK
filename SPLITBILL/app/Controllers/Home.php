<?php
namespace App\Controllers;

use App\Models\ExpenseGroup;
use DomainException;

class Home extends BaseController
{
    private function context(bool $pdf=false): array
    {
        $uid = session('uid');
        $page = $pdf ? 'laporan' : $this->request->getGet('page');
        $db = db_connect();
        if ($code=$this->request->getGet('join')) {
            if (is_string($code) && preg_match('/^[A-F0-9]{12}$/',$code)) session()->set('invite',$code);
        }
        if (!$uid) return ['page'=>$page==='daftar'?'daftar':'login'];
        $groups = $db->query('SELECT h.*, (SELECT COUNT(*) FROM group_members WHERE group_id=h.id AND active=1) people,
        (SELECT COUNT(*) FROM expenses WHERE group_id=h.id) transactions,
        (SELECT COALESCE(SUM(IF(e.paid_by=m.id,s.amount,0)-IF(s.member_id=m.id,s.amount,0)),0) FROM expenses e JOIN expense_shares s ON s.expense_id=e.id WHERE e.group_id=h.id AND s.status IN ("Belum","Menunggu")) balance FROM expense_groups h JOIN group_members m ON m.group_id=h.id WHERE m.user_id=? AND m.active=1 ORDER BY h.archived,h.id',[$uid])->getResultArray();
        $group = array_column($groups,null,'id')[session('gid')] ?? null;
        $user = $db->table('users')->where('id',$uid)->get()->getRowArray();
        if (!$group) return compact('groups','user','group')+['page'=>$page==='profil'?'profil':'grup'];
        $ledger = new ExpenseGroup($group['id'],$uid);
        $events=$ledger->scoped('activity')->orderBy('id DESC')->limit(50)->get()->getResultArray();
        $seen=$db->table('group_members')->where('id',$ledger->me)->get()->getRow('seen');
        $unread=count(array_filter($events,fn($e)=>$e['id']>$seen && $e['actor']!=$ledger->me));
        if ($page==='aktivitas' && $events) {
            $db->table('group_members')->where('id',$ledger->me)->update(['seen'=>$events[0]['id']]);
            $unread=0;
        }
        $nav = [
            
            'home'=>'Dashboard', 'expenses'=>'Riwayat transaksi',
            'bills'=>'Tagihan', 'kategori'=>'Kategori', 'laporan'=>'Laporan', 'grup'=>'Grup','aktivitas'=>'Aktivitas'.($unread?' ('.$unread.')':''),'profil'=>'Profil',
        ];
        if (!is_string($page) || !isset($nav[$page])) $page='home';
        $filter = [];
        if (in_array($page, ['expenses','laporan'], true)) {
            foreach (['q','from','to','category','payer'] as $key) {
                $value = $this->request->getGet($key);
                if (is_string($value) && trim($value) !== '') $filter[$key] = trim($value);
            }
        }
        $search=$this->request->getGet('q');
        $search=is_string($search)?trim($search):'';
        $categoryRows=$page==='kategori'?$ledger->categories($search):[];
        return compact('categoryRows','search','events','user','group','groups','ledger','nav','page','filter')+$ledger->overview($filter,$page==='laporan');
    }

    public function index()
    {
        return view('splitbill',$this->context());
    }

    public function pdf()
    {
        $data = $this->context(true);
        if (!isset($data['ledger'])) return redirect()->to('/');
        $pdf = new \Dompdf\Dompdf();
        $html = '<!doctype html><html><head><meta charset="utf-8"><style>'
            .'body{font:12px Helvetica,sans-serif;color:#20213f}h2,h3{color:#4334aa}th{text-align:left}'
            .'</style></head><body>'.view('report',$data).'</body></html>';
        $pdf->setPaper('A4');
        $pdf->loadHtml($html,'UTF-8');
        $pdf->render();
        return $this->response->download('SPLITBILL-'.date('Y-m-d').'.pdf',$pdf->output());
    }

    public function proof($id)
    {
        if (!session('gid') || !session('uid')) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $ledger=new ExpenseGroup((int)session('gid'),(int)session('uid'));
        $p=$ledger->scoped('payments')->where('id',$id)->get()->getRowArray();
        if (!$p || !$p['proof'] || !in_array($ledger->me,[$p['sender'],$p['receiver']])) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        return $this->response->setHeader('Cache-Control','private, no-store')->setContentType(str_contains($p['proof'],'image/png')?'image/png':'image/jpeg')->setBody(base64_decode(explode(',',$p['proof'])[1]));
    }

    public function save()
    {
        $d = $this->request->getPost();
        $action = $d['action'] ?? '';
        if ($action==='logout') {
            session()->destroy();
            return redirect()->to('/');
        }
        $db = db_connect();
        $db->transException(true)->transBegin();
        try {
            $uid = session('uid');
            $gid = session('gid');
            if (!is_string($action)) throw new DomainException('Aksi tidak valid.');
            unset($d['image']);
            $file=$this->request->getFile('image');
            if ($file && $file->getError()!==UPLOAD_ERR_NO_FILE) {
                if (!$file->isValid() || $file->getSize()>1500000 || !in_array($file->getMimeType(),['image/jpeg','image/png']) || !@getimagesize($file->getTempName())) throw new DomainException('Gunakan JPG atau PNG hingga 1,5 MB.');
                $d['image']='data:'.$file->getMimeType().';base64,'.base64_encode(file_get_contents($file->getTempName()));
            }
            if (!$uid) {
                $email = strtolower(trim($d['email'] ?? ''));
                $pass = $d['password'] ?? '';
                if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>190) throw new DomainException('Email tidak valid.');
                $account = $db->table('users')->where('email',$email)->get()->getRowArray();
                if ($action==='register') {
                    $name = trim($d['name'] ?? '');
                    if (!$name || mb_strlen($name)>80 || strlen($pass)<8 || strlen($pass)>72) throw new DomainException('Isi nama dan kata sandi 8–72 byte.');
                    if ($account) throw new DomainException('Email sudah terdaftar.');
                    $db->table('users')->insert(compact('name','email')+['password_hash'=>password_hash($pass,PASSWORD_DEFAULT)]);
                    $uid = $db->insertID();
                } else {
                    if ($action!=='login' || !$account || !password_verify($pass,$account['password_hash'])) throw new DomainException('Email atau kata sandi salah.');
                    $uid = $account['id'];
                }
                $gid = $db->table('group_members')->where(['user_id'=>$uid,'active'=>1])->orderBy('group_id = '.(int)($account['last_group']??0),'DESC',false)->get()->getRow('group_id');
                session()->regenerate(true);
            } elseif ($action==='profile') {
                $account=$db->table('users')->where('id',$uid)->get()->getRowArray();
                $name=trim($d['name']);
                $email=strtolower(trim($d['email']));
                if (!$name || mb_strlen($name)>80 || strlen($email)>190 || !filter_var($email,FILTER_VALIDATE_EMAIL) || !password_verify($d['current'],$account['password_hash'])) throw new DomainException('Periksa nama, email, dan kata sandi saat ini.');
                $changes=compact('name','email');
                if (isset($d['image'])) $changes['avatar']=$d['image'];
                if ($d['password']!=='') {
                    if (strlen($d['password'])<8 || strlen($d['password'])>72) throw new DomainException('Kata sandi harus 8–72 byte.');
                    $changes['password_hash']=password_hash($d['password'],PASSWORD_DEFAULT);
                }
                $db->table('users')->where('id',$uid)->update($changes);
            } elseif (in_array($action,['create','join'],true)) {
                if ($action==='create') {
                    $name = trim($d['name'] ?? '');
                    if (!$name || mb_strlen($name)>80) throw new DomainException('Nama grup tidak valid.');
                    $db->table('expense_groups')->insert(compact('name')+['invite_code'=>strtoupper(bin2hex(random_bytes(6))),'created_by'=>$uid]);
                    $gid = $db->insertID();
                    ExpenseGroup::seedCategories($db,$gid);
                } else {
                    $gid = $db->table('expense_groups')->where('archived',0)->where('invite_code',strtoupper(trim($d['code'])))->get()->getRow('id');
                    if (!$gid) throw new DomainException('Kode undangan tidak ditemukan.');
                }
                $key = ['group_id'=>$gid,'user_id'=>$uid];
                $db->query("INSERT INTO group_members(group_id,user_id,role) VALUES (?,?,?) ON DUPLICATE KEY UPDATE active=1",[$gid,$uid,$action==='create'?'admin':'user']);
                if ($action==='join') session()->remove('invite');
            } elseif ($action==='switch') {
                $gid = (int)$d['id'];
                new ExpenseGroup($gid,$uid);
            } else {
                if (isset($d['group_id']) && (int)$d['group_id'] !== (int)$gid) {
                    throw new DomainException('Grup aktif sudah berubah. Muat ulang halaman sebelum menyimpan.');
                }
                $db->query('SELECT id FROM expense_groups WHERE id=? FOR UPDATE',[$gid]);
                (new ExpenseGroup((int)$gid,$uid))->updateData($action,$d);
            }
            if ($action==='leave') $gid=null;
            $db->table('users')->where('id',$uid)->update(['last_group'=>$gid]);
            if (!$db->transStatus() || !$db->transCommit()) throw new DomainException('Perubahan gagal disimpan.');
            session()->set(compact('uid','gid'));
            $dest=(session('invite') && in_array($action,['login','register']))?'grup':($d['page']??'home');
            $next = redirect()->to('/?page='.urlencode($dest).($dest==='expenses'?'&'.http_build_query($d['filters']??[]):''));
            $message = match ($action) {
                'login', 'switch' => null,
                'register' => 'Akun berhasil dibuat. Buat grup atau masukkan kode undangan.',
                'add' => 'Anggota berhasil ditambahkan.',
                'submit' => 'Pembayaran menunggu verifikasi penerima.',
                'verify' => 'Pembayaran lunas.',
                'categoryCreate'=>'Kategori ditambahkan.',
                'categoryUpdate'=>'Kategori diperbarui.',
                'categoryDelete'=>'Kategori dihapus.',
                'delete' => 'Transaksi dihapus.',
                default => 'Perubahan tersimpan.',
            };
            return $message ? $next->with('message', $message) : $next;
        } catch (\Throwable $e) {
            $db->transRollback();
            if (!$e instanceof DomainException) log_message('error','{exception}',['exception'=>$e]);
            return redirect()->back()->with('error',$e instanceof DomainException ? $e->getMessage() : 'Tidak bisa menyimpan. Periksa isian atau keterkaitan data.');
        }
    }
}