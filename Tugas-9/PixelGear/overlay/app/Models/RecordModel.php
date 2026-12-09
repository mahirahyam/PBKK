<?php
namespace App\Models;
use CodeIgniter\Model;
class RecordModel extends Model {
 public function forTable(string $table,array $fields): self { $this->table=$table; $this->allowedFields=$fields; return $this; }
}
