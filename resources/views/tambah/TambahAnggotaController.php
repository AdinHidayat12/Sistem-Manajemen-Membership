<?php

namespace App\Http\Controllers\tambah; // ← penting: ada \tambah di sini

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TambahAnggotaController extends Controller
{
    public function index()
    {
        return view('tambah.create'); // pastikan view-nya ada di resources/views/tambah/create.blade.php
    }
}