<?php

namespace App\Http\Controllers\Kasir\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\RedirectResponse;

class PelangganDestroyController extends Controller
{
    public function __invoke(Pelanggan $pelanggan): RedirectResponse
    {
        $pelanggan->delete();

        return redirect()
            ->route('kasir.pelanggan.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
