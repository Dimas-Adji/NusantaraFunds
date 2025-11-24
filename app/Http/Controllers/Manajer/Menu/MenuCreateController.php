<?php

namespace App\Http\Controllers\Manajer\Menu;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use Illuminate\View\View;

class MenuCreateController extends Controller
{
    public function __invoke(): View
    {
        $categories = KategoriMenu::orderBy('nama_kategori')->get();

        return view('manajer.menu.create', compact('categories'));
    }
}
