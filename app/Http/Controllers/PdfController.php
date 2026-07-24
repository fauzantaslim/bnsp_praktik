<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function exportBarang()
    {
        $barangs = Barang::all();
        
        $pdf = Pdf::loadView('barangs.pdf', compact('barangs'));
        
        return $pdf->download('laporan-barang.pdf');
    }
}
