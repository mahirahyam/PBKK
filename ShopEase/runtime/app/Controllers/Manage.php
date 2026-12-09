<?php
namespace App\Controllers;
use App\Models\ProductModel;
use App\Models\EmployeeModel;
use CodeIgniter\Exceptions\PageNotFoundException;
class Manage extends BaseController {
    protected $helpers = ['url','form'];
    private function model($resource) {
        return $resource === 'products' ? new ProductModel() : new EmployeeModel();
    }
    private function fields($resource) {
        return $resource === 'products' ? ['name'=>'Nama produk','category'=>'Kategori','price'=>'Harga','stock'=>'Stok','icon'=>'Ikon','description'=>'Deskripsi'] : ['name'=>'Nama karyawan','email'=>'Email','position'=>'Jabatan'];
    }
    public function index($resource) {
        return view('manage',['resource'=>$resource,'fields'=>$this->fields($resource),'rows'=>$this->model($resource)->findAll(),'mode'=>'list']);
    }
    public function form($resource,$id=null) {
        $row=$id===null ? [] : $this->model($resource)->find($id);
        if ($row===null) throw PageNotFoundException::forPageNotFound();
        return view('manage',['resource'=>$resource,'fields'=>$this->fields($resource),'row'=>$row,'mode'=>'form','id'=>$id]);
    }
    public function save($resource,$id=null) {
        $model=$this->model($resource);
        if ($id!==null && !$model->find($id)) throw PageNotFoundException::forPageNotFound();
        $rules=$resource==='products' ? ['name'=>'required|max_length[150]','category'=>'required|in_list[keyboard,mouse,audio,desk]','price'=>'required|is_natural|less_than_equal_to[2147483647]','stock'=>'required|is_natural|less_than_equal_to[2147483647]','icon'=>'required|max_length[20]','description'=>'required|max_length[5000]'] : ['name'=>'required|max_length[150]','email'=>'required|valid_email|max_length[150]','position'=>'required|max_length[100]'];
        if (!$this->validate($rules)) return redirect()->back()->withInput()->with('errors',$this->validator->getErrors());
        $data=[]; foreach(array_keys($rules) as $key) $data[$key]=$this->request->getPost($key);
        $ok=$id===null ? $model->insert($data) : $model->update($id,$data);
        if (!$ok) return redirect()->back()->withInput()->with('errors',['Data gagal disimpan.']);
        return redirect()->to(site_url('manage/'.$resource))->with('message','Data berhasil disimpan.');
    }
    public function delete($resource,$id) {
        $model=$this->model($resource);
        if (!$model->find($id)) throw PageNotFoundException::forPageNotFound();
        $ok=$model->delete($id);
        return redirect()->to(site_url('manage/'.$resource))->with('message',$ok?'Data dihapus.':'Data gagal dihapus.');
    }
}
