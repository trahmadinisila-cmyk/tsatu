<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('mahasiswa');
    }

    public function show($nama)
    {
        return "Nama mahasiswa: {$nama}";
    }
}
