<?php
namespace App\Models;
use CodeIgniter\Model;
class ProductModel extends Model {
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['name','category','price','icon','description','stock'];
    public function all(): array { return $this->orderBy('id','ASC')->findAll(); }
    public function byCategory(string $category): array { return $this->where('category',$category)->orderBy('id','ASC')->findAll(); }
}
