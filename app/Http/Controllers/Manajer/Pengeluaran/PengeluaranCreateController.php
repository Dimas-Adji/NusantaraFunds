<?php

namespace App\Http\Controllers\Manajer\Pengeluaran;

use App\Http\Controllers\Controller;
use App\Models\KategoriPengeluaran;
use App\Services\ModalService;
use Carbon\Carbon;
use Illuminate\View\View;

class PengeluaranCreateController extends Controller
{
    public function __invoke(): View
    {
        $expenseCategories = KategoriPengeluaran::orderBy('nama_kategori')->get();

        $defaultDateTime = Carbon::now()->format('Y-m-d\TH:i');

        $modalSaldo = ModalService::getSaldo();

        return view('manajer.pengeluaran.create', compact(
            'expenseCategories',
            'defaultDateTime',
            'modalSaldo'
        ));
    }
}
