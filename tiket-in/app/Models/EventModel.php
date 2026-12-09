<?php
namespace App\Models;
use CodeIgniter\Model;
class EventModel extends Model {
 protected $table='events'; protected $allowedFields=['organizer_id','category_id','event_name','slug','description','poster','event_date','start_time','end_time','venue','address','status'];
 public function catalog($q='',$category=0){$this->select('events.*,event_categories.category_name')->join('event_categories','event_categories.id=events.category_id')->where('events.status','published');if($q!=='')$this->groupStart()->like('event_name',$q)->orLike('venue',$q)->groupEnd();if($category)$this->where('category_id',$category);return $this->orderBy('event_date')->findAll();}
}
