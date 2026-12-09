<?php
namespace App\Models;
use CodeIgniter\Model;
class EmployeeModel extends Model {
    protected $table = 'employees';
    protected $returnType = 'array';
    protected $allowedFields = ['name','email','position'];
}
