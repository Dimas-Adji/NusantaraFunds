<?php

namespace App\Http\Controllers\Manajer\Pendapatan;

use App\Http\Controllers\Controller;
use App\Models\KategoriPendapatan;
use App\Models\Pendapatan;
use Illuminate\View\View;

class PendapatanEditController extends Controller
{
    public function __invoke(Pendapatan $pendapatan): View
    {
        if ($pendapatan->id_manajer_input === null && $pendapatan->keterangan === 'Pendapatan otomatis dari tutup kasir.') {
            abort(403, 'Pendapatan dari tutup kasir tidak dapat diedit.');
        }

        $incomeCategories = KategoriPendapatan::orderBy('nama_kategori')->get();

        return view('manajer.pendapatan.edit', compact(
            'pendapatan',
            'incomeCategories'
        ));
    }
}
