<?php

namespace App\Http\Controllers\Manajer\Jabatan;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use Illuminate\View\View;

class JabatanIndexController extends Controller
{
    public function __invoke(): View
    {
        $jabatanList = Jabatan::withCount('karyawan')
            ->orderBy('nama_jabatan')
            ->get();

        return view('manajer.karyawan.jabatan', compact('jabatanList'));
    }
}
