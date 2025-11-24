<?php

namespace App\Http\Controllers\Manajer\Menu;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\View\View;

class MenuShowController extends Controller
{
    public function __invoke(Menu $menu): View
    {
        $menu->load(['kategori', 'manajerInput', 'manajerUpdate']);

        return view('manajer.menu.show', compact('menu'));
    }
}
