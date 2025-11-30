<?php

namespace App\Http\Controllers\Kasir\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\KategoriMenu;
use App\Models\Pelanggan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiCreateController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $today = Carbon::today();
        $todayDate = $today->toDateString();

        $sessionIsOpen = (bool) $request->session()->get('kasir_is_open', false);
        $sessionDate = $request->session()->get('kasir_open_date');

        if ($sessionIsOpen && $sessionDate !== $todayDate) {
            $sessionIsOpen = false;
            $request->session()->forget(['kasir_is_open', 'kasir_open_date']);
            $sessionDate = null;
        }

        $kasirIsOpen = $sessionIsOpen;
        $kasirOpenDate = $sessionDate;
        $kasirOpenDateLabel = $sessionDate ? Carbon::parse($sessionDate)->format('d M Y') : null;

        $menuGroups = Menu::query()
            ->with('kategori')
            ->where('stok', '>', 0)
            ->where('is_deleted', false)
            ->orderBy('nama_menu')
            ->get()
            ->groupBy(function (Menu $menu) {
                return $menu->kategori->nama_kategori ?? 'Tanpa Kategori';
            })
            ->sortKeys();

        $categories = KategoriMenu::orderBy('nama_kategori')->get();

        $pelangganList = Pelanggan::orderBy('nama_pelanggan')->get();

        return view('kasir.transaksi.create', [
            'menuGroups' => $menuGroups,
            'categories' => $categories,
            'pelangganList' => $pelangganList,
            'kasirIsOpen' => $kasirIsOpen,
            'kasirOpenDate' => $kasirOpenDate,
            'kasirOpenDateLabel' => $kasirOpenDateLabel,
        ]);
    }
}
