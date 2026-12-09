<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;
class DemoSeeder extends Seeder {
 public function run(){
 if($this->db->table('roles')->countAll()) throw new \RuntimeException('Database demo sudah diisi.');
 foreach(['admin','organizer','officer','customer'] as $i=>$role){$this->db->table('roles')->insert(['id'=>$i+1,'role_name'=>$role]);$this->db->table('users')->insert(['id'=>$i+1,'role_id'=>$i+1,'name'=>ucfirst($role).' Demo','email'=>$role.'@tiketin.test','password'=>password_hash('Demo12345!',PASSWORD_DEFAULT)]);}
 $cats=['Seminar','Konser','Workshop','Festival','Pendidikan','Komunitas'];foreach($cats as $i=>$c)$this->db->table('event_categories')->insert(['id'=>$i+1,'category_name'=>$c]);
 $names=['Tech Future Summit','Soundwave Music Fest','Creative Design Workshop','Art & Culture Festival','Campus Innovation Expo','Community Meetup','Digital Business Summit','Indie Music Night','Game Development Workshop','Creative Market'];
 foreach($names as $i=>$name){$id=$i+1;$date=date('Y-m-d',strtotime('+'.(14+$i*7).' days'));$this->db->table('events')->insert(['id'=>$id,'organizer_id'=>2,'category_id'=>$i%6+1,'event_name'=>$name,'slug'=>strtolower(str_replace(' ','-',$name)),'description'=>'Temukan pengalaman baru bersama komunitas di '.$name.'.','event_date'=>$date,'start_time'=>'09:00:00','end_time'=>'16:00:00','venue'=>['Surabaya','Jakarta','Bandung'][$i%3],'address'=>'Gedung acara demo','status'=>'published']);foreach(['Regular','VIP'] as $j=>$type)$this->db->table('ticket_categories')->insert(['event_id'=>$id,'ticket_name'=>$type,'price'=>50000+$i*5000+$j*100000,'quota'=>100,'sale_start'=>date('Y-m-d H:i:s',strtotime('-1 day')),'sale_end'=>$date.' 08:00:00']);$this->db->table('event_officers')->insert(['event_id'=>$id,'officer_id'=>3,'assigned_at'=>date('Y-m-d H:i:s')]);}
 }
}
