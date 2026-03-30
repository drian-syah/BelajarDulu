<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard',
            'Dashboard' => 'active'
        ];
        return view('dashboard', $data);
    }
}
