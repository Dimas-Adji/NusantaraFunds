<?php

namespace App\Http\Controllers\Manajer\Pengeluaran;

use App\Http\Controllers\Controller;
use App\Models\KategoriPengeluaran;
use App\Models\Pengeluaran;
use Illuminate\View\View;

class PengeluaranEditController extends Controller
{
    public function __invoke(Pengeluaran $pengeluaran): View
    {
        $expenseCategories = KategoriPengeluaran::orderBy('nama_kategori')->get();

        return view('manajer.pengeluaran.edit', compact(
            'pengeluaran',
            'expenseCategories'
        ));
    }
}
