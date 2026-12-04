<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    // Halaman daftar menu
    public function index()
    {
        return view('landing.semua-menu');
    }

    public function show()
    {
        return view('landing.menudetail');
    }
}
