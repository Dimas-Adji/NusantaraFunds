<?php

namespace App\Http\Controllers\Manajer\Pendapatan\Kategori;

use App\Http\Controllers\Controller;
use App\Models\KategoriPendapatan;
use Illuminate\View\View;

class KategoriPendapatanIndexController extends Controller
{
    public function __invoke(): View
    {
        $categories = KategoriPendapatan::withCount('pendapatan')
            ->orderBy('nama_kategori')
            ->get();

        return view('manajer.pendapatan.kategori', compact('categories'));
    }
}
