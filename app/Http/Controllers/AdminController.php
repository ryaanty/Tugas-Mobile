<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\MataKuliah;

class AdminController extends Controller
{
    /**
     * Dashboard admin dengan statistik data asli (bukan angka statis).
     */
    public function index()
    {
        return view('admin.dashboard', [
            'jumlahMahasiswa' => Mahasiswa::count(),
            'jumlahDosen'     => Dosen::count(),
            'jumlahMatkul'    => MataKuliah::count(),
        ]);
    }
}
