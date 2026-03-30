<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HistoryAdminController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'History Admin',
            'historyA' => 'active'
        ];
        return view('admin.history.index', $data);
    }
}
