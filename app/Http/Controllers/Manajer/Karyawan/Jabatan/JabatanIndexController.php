<?php

namespace App\Http\Controllers\Manajer\Karyawan\Jabatan;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use Illuminate\View\View;

class JabatanIndexController extends Controller
{
    public function __invoke(): View
    {
        $jabatanList = Jabatan::withCount('karyawan')
            ->orderBy('nama_jabatan')
            ->paginate(30);

        return view('manajer.karyawan.jabatan', compact('jabatanList'));
    }
}
