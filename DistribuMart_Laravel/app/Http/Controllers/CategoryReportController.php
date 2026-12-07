<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Barryvdh\DomPDF\Facade\Pdf;

class CategoryReportController extends Controller
{
    public function generate()
    {
        $categories = Category::all();

        $pdf = Pdf::loadView('categories.report', compact('categories'));

        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('laporan-kategori-produk.pdf');
    }
}
