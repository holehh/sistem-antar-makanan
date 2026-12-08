<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminDatatableController extends Controller
{
    //
    public function index()
    {
        return view('admin.admindatatable');
    }
}
