<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\Menu;

class HomeController extends Controller
{
    public function index()
    {
        $promos = Promo::query()
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $menus = Menu::query()
            ->latest()
            ->take(6)
            ->get();

        return view('landing.home', compact('promos', 'menus'));
    }
}
