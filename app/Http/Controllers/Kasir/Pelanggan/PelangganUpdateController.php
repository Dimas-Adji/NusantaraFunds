<?php

namespace App\Http\Controllers\Kasir\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PelangganUpdateController extends Controller
{
    public function __invoke(Request $request, Pelanggan $pelanggan): RedirectResponse
    {
        $data = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:15'],
        ]);

        $pelanggan->update([
            'nama_pelanggan' => $data['nama_pelanggan'],
            'no_hp' => $data['no_hp'] ?? '',
        ]);

        return redirect()
            ->route('kasir.pelanggan.index')
            ->with('success', 'Pelanggan berhasil diperbarui.');
    }
}
