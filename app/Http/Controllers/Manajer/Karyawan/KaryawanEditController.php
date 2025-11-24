<?php

namespace App\Http\Controllers\Manajer\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Karyawan;
use Illuminate\View\View;

class KaryawanEditController extends Controller
{
    public function __invoke(Karyawan $karyawan): View
    {
        $jabatanList = Jabatan::orderBy('nama_jabatan')->get();

        return view('manajer.karyawan.edit', compact('karyawan', 'jabatanList'));
    }
}
