<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PengaduanSiswaController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Data Pengaduan',
            'menuPengaduanS' => 'active'
        ];
        return view('siswa.pengaduan.index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Buat Pengaduan Aspirasi',
            'menuPengaduan' => 'active'
        ];
        return view('siswa.pengaduan.create', $data);
    }
}