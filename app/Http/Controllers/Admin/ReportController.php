<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    public function fleet(): Response
    {
        $mobils = Mobil::orderBy('nama_mobil')->get();
        $pdf = Pdf::loadView('admin.reports.fleet', ['mobils' => $mobils, 'createdAt' => now()])->setPaper('a4', 'landscape');
        return $pdf->download('laporan-armada-kholik-rent-car.pdf');
    }
}
