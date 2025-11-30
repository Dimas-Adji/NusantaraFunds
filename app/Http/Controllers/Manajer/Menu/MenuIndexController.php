<?php

namespace App\Http\Controllers\Manajer\Menu;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuIndexController extends Controller
{
    public function __invoke(Request $request): View|JsonResponse
    {
        $searchQuery = $request->string('search')->toString();
        $categoryFilter = $request->input('category');

        $categories = KategoriMenu::orderBy('nama_kategori')->get();

        $menuQuery = Menu::query()
            ->with(['kategori', 'manajerInput'])
            ->where('is_deleted', 0)
            ->orderBy('nama_menu');

        if ($searchQuery !== '') {
            $menuQuery->where(function ($query) use ($searchQuery) {
                $query
                    ->where('nama_menu', 'like', "%{$searchQuery}%")
                    ->orWhereRaw('CAST(harga AS CHAR) LIKE ?', ["%{$searchQuery}%"])
                    ->orWhereHas('kategori', function ($q) use ($searchQuery) {
                        $q->where('nama_kategori', 'like', "%{$searchQuery}%");
                    });
            });
        }

        if (!empty($categoryFilter)) {
            $menuQuery->where('id_kategori', $categoryFilter);
        }

        $menuList = $menuQuery->paginate(30)->withQueryString();

        $totalMenuCount = (int) Menu::where('is_deleted', 0)->count();
        $avgPrice = (float) (Menu::where('is_deleted', 0)->avg('harga') ?? 0);
        $lowStockCount = (int) Menu::where('is_deleted', 0)
            ->where('stok', '<=', 5)
            ->count();
        $categoryCount = (int) $categories->count();

        $avgPriceDisplay = 'Rp ' . number_format($avgPrice, 0, ',', '.');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'rows' => view('manajer.menu.partials.table-rows', compact('menuList'))->render(),
                    'pagination' => $menuList->links('pagination::custom')->toHtml(),
                    'cards' => view('manajer.menu.partials.card-rows', compact('menuList'))->render(),
                    'stats' => [
                        'total_menu' => $totalMenuCount,
                        'avg_price' => $avgPrice,
                        'avg_price_display' => $avgPriceDisplay,
                        'low_stock_count' => $lowStockCount,
                        'category_count' => $categoryCount,
                    ],
                ],
            ]);
        }

        return view('manajer.menu.index', compact(
            'categories',
            'menuList',
            'searchQuery',
            'categoryFilter',
            'totalMenuCount',
            'avgPriceDisplay',
            'lowStockCount',
            'categoryCount'
        ));
    }
}
