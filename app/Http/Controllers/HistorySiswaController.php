<?php

namespace App\Http\Controllers;


class HistorySiswaController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Data Pengaduan',
            'menuHistoryS' => 'active'
        ];
        return view('siswa.history.index', $data);
    }
}
