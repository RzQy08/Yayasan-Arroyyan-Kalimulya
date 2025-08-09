<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index() {
        return view('index');
    }
    
    public function tentang() {
        return view('tentang');
    }
    
    public function program() {
        return view('program');
    }
    
    public function galeri() {
        return view('galeri');
    }
    
    public function kontak() {
        return view('kontak');
    }
}
