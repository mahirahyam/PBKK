<?php
namespace App\Controllers;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;
class Products extends BaseController {
    protected $helpers = ['url'];
    public function index() { return view('shop',['title'=>'Katalog','page'=>'catalog','products'=>(new ProductModel())->all(),'category'=>'all']); }
    public function category(string $category) {
        if(!in_array($category,['keyboard','mouse','audio','desk'],true)) throw PageNotFoundException::forPageNotFound();
        return view('shop',['title'=>'Katalog','page'=>'catalog','products'=>(new ProductModel())->byCategory($category),'category'=>$category]);
    }
    public function detail(int $id) {
        $product=(new ProductModel())->find($id);
        if(!$product) throw PageNotFoundException::forPageNotFound();
        return view('shop',['title'=>$product['name'],'page'=>'detail','product'=>$product]);
    }
}
