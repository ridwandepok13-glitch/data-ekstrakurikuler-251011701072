<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKegiatan = Kegiatan::count();

        $totalHari = Kegiatan::distinct('hari')->count('hari');

        $kegiatanTerbaru = Kegiatan::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalKegiatan',
            'totalHari',
            'kegiatanTerbaru'
        ));
    }
}