<?php

namespace App\Http\Controllers;

use App\Models\Gaji;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\Periode;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKaryawan = Karyawan::count();
        $totalJabatan = Jabatan::count();
        $totalPeriode = Periode::count();
        $totalGaji = Gaji::count();
        $totalGajiAmount = Gaji::sum('gaji_bersih');
        $recentKaryawans = Karyawan::latest()->limit(5)->get();

        return view('dashboard', compact(
            'totalKaryawan',
            'totalJabatan',
            'totalPeriode',
            'totalGaji',
            'totalGajiAmount',
            'recentKaryawans'
        ));
    }
}
