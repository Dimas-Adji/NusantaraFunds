<?php

namespace App\Http\Controllers\Manajer\Menu;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\View\View;

class MenuEditController extends Controller
{
    public function __invoke(Menu $menu): View
    {
        $categories = KategoriMenu::orderBy('nama_kategori')->get();

        return view('manajer.menu.edit', compact('menu', 'categories'));
    }
}
