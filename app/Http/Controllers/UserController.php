<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('user.beranda');
    }
    public function daftarPerangkat()
    {
        return view('user.daftar_perangkat');
    }
    public function laporan()
    {
        return view('user.laporan');
    }
    public function beranda()
    {
        return view('user.beranda');
    }
}
