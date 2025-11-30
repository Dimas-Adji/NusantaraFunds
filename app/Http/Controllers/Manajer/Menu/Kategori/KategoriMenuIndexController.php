<?php

namespace App\Http\Controllers\Manajer\Menu\Kategori;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use Illuminate\View\View;

class KategoriMenuIndexController extends Controller
{
    public function __invoke(): View
    {
        $categories = KategoriMenu::withCount('menu')
            ->orderBy('nama_kategori')
            ->get();

        return view('manajer.menu.kategori', compact('categories'));
    }
}
