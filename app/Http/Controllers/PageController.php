<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    //halaman utama
    public function home()
    {
        return view('home');
    }

    //informasi sampah
    public function informasi()
    {
        return view('informasi.index');
    }
}