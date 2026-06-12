<?php

namespace App\Http\Controllers;

use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $pegawai = User::all();

        return view('dashboard', compact('pegawai'));
    }
}