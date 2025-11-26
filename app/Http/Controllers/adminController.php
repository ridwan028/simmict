<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class adminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }
    public function daftaradmin()
    {
        return view('admin.tambah_admin');
    }

}
