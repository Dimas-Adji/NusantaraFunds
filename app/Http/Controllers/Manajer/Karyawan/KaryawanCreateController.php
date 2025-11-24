<?php

namespace App\Http\Controllers\Manajer\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use Illuminate\View\View;

class KaryawanCreateController extends Controller
{
    public function __invoke(): View
    {
        $jabatanList = Jabatan::orderBy('nama_jabatan')->get();

        return view('manajer.karyawan.create', compact('jabatanList'));
    }
}
