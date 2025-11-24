<?php

namespace App\Http\Controllers\Manajer\Pengeluaran;

use App\Http\Controllers\Controller;
use App\Models\KategoriPengeluaran;
use Illuminate\View\View;

class KategoriPengeluaranIndexController extends Controller
{
    public function __invoke(): View
    {
        $categories = KategoriPengeluaran::withCount('pengeluaran')
            ->orderBy('nama_kategori')
            ->get();

        return view('manajer.pengeluaran.kategori', compact('categories'));
    }
}
