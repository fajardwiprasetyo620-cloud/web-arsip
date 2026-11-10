<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PanduanController extends Controller
{
    /**
     * Download Buku Manual Panduan Operasional Standar (SOP) Kearsipan BPJS Ketenagakerjaan (PDF)
     */
    public function sopPdf()
    {
        $pdf = Pdf::loadView('panduan.sop-pdf');
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('Buku_Panduan_SOP_Kearsipan_BPJS_Rawamangun.pdf');
    }
}
