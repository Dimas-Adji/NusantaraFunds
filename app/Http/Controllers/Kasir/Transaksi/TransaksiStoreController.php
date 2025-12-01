<?php

namespace App\Http\Controllers\Kasir\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransaksiStoreController extends Controller
{
    public function __invoke(Request $request)
    {
        $sessionIsOpen = (bool) $request->session()->get('kasir_is_open', false);
        $sessionDate = $request->session()->get('kasir_open_date');
        $today = Carbon::today()->toDateString();

        if (! $sessionIsOpen || ! $sessionDate || $sessionDate !== $today) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kasir belum dibuka untuk hari ini. Silakan buka kasir terlebih dahulu.',
                ], 422);
            }

            return redirect()
                ->route('kasir.transaksi.index')
                ->with('error', 'Kasir belum dibuka untuk hari ini. Silakan buka kasir terlebih dahulu.');
        }

        $data = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:15'],
            'metode_pembayaran' => ['required', 'in:cash,dana,qris'],
            'bayar_tunai' => ['nullable', 'boolean'],
            'menu' => ['required', 'array'],
            'menu.*' => ['nullable', 'integer', 'min:0'],
            'pelanggan_id' => ['nullable', 'string'],
        ]);

        $bayarTunai = (bool) ($data['bayar_tunai'] ?? false);

        $selectedMenu = [];

        foreach ($data['menu'] as $menuId => $qty) {
            $qtyInt = (int) $qty;

            if ($qtyInt > 0) {
                $selectedMenu[$menuId] = $qtyInt;
            }
        }

        if (count($selectedMenu) === 0) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors' => [
                        'menu' => ['Minimal pilih 1 menu.'],
                    ],
                ], 422);
            }

            return back()
                ->withInput()
                ->withErrors([
                    'menu' => 'Minimal pilih 1 menu.',
                ]);
        }

        $menus = Menu::query()
            ->whereIn('id_menu', array_keys($selectedMenu))
            ->where('is_deleted', false)
            ->get()
            ->keyBy('id_menu');

        if ($menus->isEmpty() || $menus->count() !== count($selectedMenu)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors' => [
                        'menu' => ['Sebagian menu yang dipilih tidak ditemukan atau sudah tidak aktif.'],
                    ],
                ], 422);
            }

            return back()
                ->withInput()
                ->withErrors([
                    'menu' => 'Sebagian menu yang dipilih tidak ditemukan atau sudah tidak aktif.',
                ]);
        }

        // Validasi stok tersedia
        $insufficientStock = [];
        foreach ($selectedMenu as $menuId => $qty) {
            $menu = $menus->get($menuId);
            if ($menu && $menu->stok < $qty) {
                $insufficientStock[] = [
                    'nama' => $menu->nama_menu,
                    'tersedia' => $menu->stok,
                    'dibutuhkan' => $qty
                ];
            }
        }

        if (!empty($insufficientStock)) {
            $errorMessage = 'Stok tidak mencukupi untuk beberapa menu:<br>';
            foreach ($insufficientStock as $stock) {
                $errorMessage .= "- {$stock['nama']}: tersedia {$stock['tersedia']}, dibutuhkan {$stock['dibutuhkan']}<br>";
            }
            
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors' => [
                        'menu' => [$errorMessage],
                    ],
                ], 422);
            }

            return back()
                ->withInput()
                ->withErrors([
                    'menu' => $errorMessage,
                ]);
        }

        $user = $request->user();

        $transaksi = DB::transaction(function () use ($data, $selectedMenu, $menus, $user, $bayarTunai) {
            $pelanggan = null;

            if (! empty($data['pelanggan_id'] ?? null)) {
                $pelanggan = Pelanggan::find($data['pelanggan_id']);
            }

            if (! $pelanggan) {
                $pelanggan = Pelanggan::firstOrCreate(
                    [
                        'nama_pelanggan' => $data['nama_pelanggan'],
                        'no_hp' => $data['no_hp'] ?? '',
                    ],
                    [
                        'id_pelanggan' => (string) Str::uuid(),
                    ]
                );
            } else {
                $newNoHp = $data['no_hp'] ?? '';
                if ($newNoHp !== '' && $newNoHp !== $pelanggan->no_hp) {
                    $pelanggan->no_hp = $newNoHp;
                    $pelanggan->save();
                }
            }

            $totalSebelumDiskon = 0.0;

            foreach ($selectedMenu as $menuId => $qty) {
                $menu = $menus->get($menuId);

                if (! $menu) {
                    continue;
                }

                $totalSebelumDiskon += (float) $menu->harga * $qty;
            }

            $diskonTotal = 0.0;

            if ($totalSebelumDiskon > 0) {
                $diskon = DB::table('diskon_total')
                    ->where('min_total', '<=', $totalSebelumDiskon)
                    ->where(function ($query) use ($totalSebelumDiskon) {
                        $query->where('max_total', '>=', $totalSebelumDiskon)
                            ->orWhereNull('max_total');
                    })
                    ->orderByDesc('persen_diskon')
                    ->first();

                if ($diskon) {
                    $diskonTotal = $totalSebelumDiskon * ((float) $diskon->persen_diskon / 100);
                }
            }

            $statusPembayaran = 'lunas';

            $idTransaksi = 'TRX' . now()->format('YmdHis') . random_int(100, 999);

            $transaksi = new Transaksi();
            $transaksi->id_transaksi = $idTransaksi;
            $transaksi->tanggal = now();
            $transaksi->id_kasir = $user?->id_user;
            $transaksi->id_pelanggan = $pelanggan->id_pelanggan;
            $transaksi->total_sebelum_diskon = $totalSebelumDiskon;
            $transaksi->diskon_total = $diskonTotal;
            $transaksi->total_bayar = $totalSebelumDiskon - $diskonTotal;
            $transaksi->metode_pembayaran = $data['metode_pembayaran'];
            $transaksi->status_pembayaran = $statusPembayaran;
            $transaksi->is_deleted = false;
            $transaksi->save();

            foreach ($selectedMenu as $menuId => $qty) {
                $menu = $menus->get($menuId);

                if (! $menu) {
                    continue;
                }

                $harga = (float) $menu->harga;
                $subtotalKotor = $harga * $qty;
                $diskonMenuNominal = 0.0;

                $diskonMenu = DB::table('diskon_menu')
                    ->where('id_menu', $menuId)
                    ->where('min_jumlah', '<=', $qty)
                    ->orderByDesc('persen_diskon')
                    ->first();

                if ($diskonMenu) {
                    $diskonMenuNominal = $subtotalKotor * ((float) $diskonMenu->persen_diskon / 100);
                }

                $subtotal = $subtotalKotor - $diskonMenuNominal;

                $detail = new TransaksiDetail();
                $detail->id_detail = (string) Str::uuid();
                $detail->id_transaksi = $idTransaksi;
                $detail->id_menu = $menuId;
                $detail->jumlah = $qty;
                $detail->harga_satuan = $harga;
                $detail->subtotal = $subtotal;
                $detail->diskon_menu = $diskonMenuNominal;
                $detail->save();

                // Kurangi stok menu secara real-time
                $menuForUpdate = Menu::lockForUpdate()->find($menuId);
                if ($menuForUpdate) {
                    $menuForUpdate->decrement('stok', $qty);
                }
            }

            return $transaksi;
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan.',
                'data' => [
                    'id_transaksi' => $transaksi->id_transaksi,
                    'struk_url' => route('kasir.transaksi.struk', $transaksi),
                ],
            ]);
        }

        return redirect()
            ->route('kasir.transaksi.create')
            ->with('success', 'Transaksi berhasil disimpan.');
    }
}
