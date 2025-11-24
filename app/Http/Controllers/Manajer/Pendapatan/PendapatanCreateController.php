<?php

namespace App\Http\Controllers\Manajer\Pendapatan;

use App\Http\Controllers\Controller;
use App\Models\KategoriPendapatan;
use Carbon\Carbon;
use Illuminate\View\View;

class PendapatanCreateController extends Controller
{
    public function __invoke(): View
    {
        $incomeCategories = KategoriPendapatan::orderBy('nama_kategori')->get();
        $defaultDateTime = Carbon::now()->format('Y-m-d\TH:i');

        return view('manajer.pendapatan.create', compact(
            'incomeCategories',
            'defaultDateTime'
        ));
    }
}
