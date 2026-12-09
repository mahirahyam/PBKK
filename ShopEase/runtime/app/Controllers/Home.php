<?php
namespace App\Controllers;
use App\Models\ProductModel;
class Home extends BaseController {
    protected $helpers = ['url'];
    public function index() { return view('shop',['title'=>'Beranda','page'=>'home','products'=>(new ProductModel())->orderBy('id','ASC')->findAll(3)]); }
    public function about() { return view('shop',['title'=>'Tentang Kami','page'=>'about']); }
    public function contact() { return view('shop',['title'=>'Kontak','page'=>'contact']); }
}
