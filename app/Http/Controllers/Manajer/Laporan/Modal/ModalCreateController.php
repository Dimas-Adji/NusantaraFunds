<?php

namespace App\Http\Controllers\Manajer\Laporan\Modal;

use App\Http\Controllers\Controller;
use App\Services\ModalService;
use Carbon\Carbon;
use Illuminate\View\View;

class ModalCreateController extends Controller
{
    public function __invoke(): View
    {
        $modalSaldo = ModalService::getSaldo();
        $defaultDateTime = Carbon::now()->format('Y-m-d\\TH:i');

        return view('manajer.modal.create', compact(
            'modalSaldo',
            'defaultDateTime'
        ));
    }
}
