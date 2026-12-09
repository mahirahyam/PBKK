<?php
namespace App\Http\Controllers;

class HelloController extends Controller
{
    public function index(string $nama = 'Bro')
    {
        return view('hello', ['nama' => $nama]);
    }
}
