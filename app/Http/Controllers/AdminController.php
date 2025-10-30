<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Data contoh (bisa diganti ambil dari DB)
        $totalTBS = 2500;
        $totalPetani = 40;
        $hargaHariIni = 1850;

        return view('admin', compact('totalTBS', 'totalPetani', 'hargaHariIni'));
    }
}
