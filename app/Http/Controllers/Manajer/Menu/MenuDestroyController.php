<?php

namespace App\Http\Controllers\Manajer\Menu;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuDestroyController extends Controller
{
    public function __invoke(Request $request, Menu $menu): RedirectResponse|JsonResponse
    {
        if ($menu->foto_menu && Storage::disk('public')->exists('menu/' . $menu->foto_menu)) {
            Storage::disk('public')->delete('menu/' . $menu->foto_menu);
        }

        $id = $menu->id_menu;

        $menu->is_deleted = 1;
        $menu->save();

        $message = 'Menu berhasil dihapus.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_menu' => $id,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.menu')
            ->with('success', $message);
    }
}
