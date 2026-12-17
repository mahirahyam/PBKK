<?php
namespace App\Database\Seeds;

use App\Models\ExpenseGroup;

class Demo extends \CodeIgniter\Database\Seeder
{
    public function run()
    {
        if ($this->db->table('users')->countAllResults()) {
            echo "Demo hanya untuk database kosong.\n";
            return;
        }
        $this->db->transException(true)->transStart();
        $ids = [];
        foreach (['Ayu','Dina','Rani'] as $name) {
            $this->db->table('users')->insert(['name'=>$name,'email'=>strtolower($name).'@example.test',
                'password_hash'=>password_hash('SplitbillDemo!26',PASSWORD_DEFAULT)]);
            $uid = $this->db->insertID();
            if (!$ids) {
                $owner = $uid;
                $this->db->table('expense_groups')->insert(['name'=>'Liburan ke Malang','invite_code'=>strtoupper(bin2hex(random_bytes(6))),'created_by'=>$uid]);
                $gid = $this->db->insertID();
                ExpenseGroup::seedCategories($this->db,$gid);
            }
            $this->db->table('group_members')->insert(['group_id'=>$gid,'user_id'=>$uid,'role'=>$uid===$owner?'admin':'user']);
            $ids[] = $this->db->insertID();
        }
        $ledger = new ExpenseGroup($gid,$owner);
        foreach ([['Makan siang','Makanan',100000],['Tiket kereta','Transportasi',225000],['Camilan perjalanan','Belanja',87000]] as $i=>[$title,$category,$amount]) {
            $ledger->updateData('edit',compact('title','category','amount')+['module'=>'expenses','date'=>date('Y-m-d',strtotime("-$i days")),'member'=>$ids[$i],'participants'=>$ids]);
        }
        $this->db->transComplete();
    }
}