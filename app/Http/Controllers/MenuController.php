<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class MenuController extends Controller
{
    // Halaman daftar menu
    public function index()
    {
        $menus = Menu::latest()->get();

        return view('landing.semua-menu', compact('menus'));
    }

    // Halaman detail menu
    public function show($id)
    {
        $menu = Menu::findOrFail($id);

        return view('landing.menudetail', compact('menu'));
    }
}
