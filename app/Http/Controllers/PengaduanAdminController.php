<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PengaduanAdminController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Data Pengaduan',
            'menuPengaduanA' => 'active'
        ];
        return view('admin.pengaduan.index', $data);
    }
}
