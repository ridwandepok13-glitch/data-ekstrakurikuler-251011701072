<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFController extends Controller
{
    public function cetak()
    {
        $kegiatans = Kegiatan::orderBy('nama_kegiatan', 'asc')->get();

        $pdf = Pdf::loadView('laporan', compact('kegiatans'));

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('laporan-kegiatan-ekstrakurikuler.pdf');
    }
}