<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\BahanBaku;
use App\Models\KategoriPendapatan;
use App\Models\KategoriPengeluaran;
use App\Models\KategoriMenu;
use App\Models\Karyawan;
use App\Models\Jabatan;
use App\Models\Menu;
use App\Models\Pendapatan;
use App\Models\Pengeluaran;
use App\Models\PotonganPerhari;
use App\Models\PotonganPermenit;
use App\Models\ShiftKaryawan;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ManajerModuleController extends Controller
{
    public function pendapatan(Request $request): View|JsonResponse
    {
        $searchQuery = $request->string('search')->toString();
        $period = $request->input('period');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $categoryFilter = $request->input('category');

        $today = Carbon::today();

        $statsHarian = Pendapatan::whereDate('tanggal_pendapatan', $today)
            ->selectRaw('COALESCE(SUM(jumlah_pendapatan), 0) as total_harian, COUNT(*) as total_transaksi, CASE WHEN COUNT(*) > 0 THEN COALESCE(SUM(jumlah_pendapatan), 0) / COUNT(*) ELSE 0 END as rata_transaksi')
            ->first();

        if (!$statsHarian) {
            $statsHarian = (object) [
                'total_harian' => 0,
                'total_transaksi' => 0,
                'rata_transaksi' => 0,
            ];
        }

        $incomeSourcesCount = Pendapatan::whereNotNull('sumber_pendapatan')
            ->distinct('sumber_pendapatan')
            ->count('sumber_pendapatan');

        $incomeCategories = KategoriPendapatan::orderBy('nama_kategori')->get();

        $pendapatanQuery = Pendapatan::query()
            ->with(['kategori', 'manajerInput'])
            ->orderByDesc('tanggal_pendapatan');

        if ($searchQuery !== '') {
            $pendapatanQuery->where(function ($query) use ($searchQuery) {
                $query
                    ->where('sumber_pendapatan', 'like', "%{$searchQuery}%")
                    ->orWhere('keterangan', 'like', "%{$searchQuery}%")
                    ->orWhereRaw('CAST(jumlah_pendapatan AS CHAR) LIKE ?', ["%{$searchQuery}%"])
                    ->orWhereHas('kategori', function ($q) use ($searchQuery) {
                        $q->where('nama_kategori', 'like', "%{$searchQuery}%");
                    });
            });
        }

        $hasManualRange = !empty($startDate) || !empty($endDate);

        if (!$hasManualRange && is_string($period) && $period !== '') {
            $now = Carbon::now();

            if ($period === 'today') {
                $startDate = $today->copy()->toDateString();
                $endDate = $today->copy()->toDateString();
            } elseif ($period === 'this_month') {
                $startDate = $now->copy()->startOfMonth()->toDateString();
                $endDate = $now->copy()->endOfMonth()->toDateString();
            } elseif ($period === 'this_year') {
                $startDate = $now->copy()->startOfYear()->toDateString();
                $endDate = $now->copy()->endOfYear()->toDateString();
            }
        }

        if (!empty($startDate)) {
            $pendapatanQuery->whereDate('tanggal_pendapatan', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $pendapatanQuery->whereDate('tanggal_pendapatan', '<=', $endDate);
        }

        if (!empty($categoryFilter)) {
            $pendapatanQuery->where('id_kategori', $categoryFilter);
        }

        $pendapatanList = $pendapatanQuery->paginate(30)->withQueryString();

        $currentDate = Carbon::now()->format('d M Y');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'rows' => view('manajer.pendapatan.partials.table-rows', compact('pendapatanList'))->render(),
                    'pagination' => (string) $pendapatanList->links(),
                ],
            ]);
        }

        return view('manajer.pendapatan.index', compact(
            'statsHarian',
            'pendapatanList',
            'searchQuery',
            'startDate',
            'endDate',
            'currentDate',
            'period',
            'incomeSourcesCount',
            'incomeCategories',
            'categoryFilter'
        ));
    }

    public function pendapatanStats(): JsonResponse
    {
        $today = Carbon::today();

        $statsHarian = Pendapatan::whereDate('tanggal_pendapatan', $today)
            ->selectRaw('COALESCE(SUM(jumlah_pendapatan), 0) as total_harian, COUNT(*) as total_transaksi, CASE WHEN COUNT(*) > 0 THEN COALESCE(SUM(jumlah_pendapatan), 0) / COUNT(*) ELSE 0 END as rata_transaksi')
            ->first();

        if (!$statsHarian) {
            $statsHarian = (object) [
                'total_harian' => 0,
                'total_transaksi' => 0,
                'rata_transaksi' => 0,
            ];
        }

        $incomeSourcesCount = Pendapatan::whereNotNull('sumber_pendapatan')
            ->distinct('sumber_pendapatan')
            ->count('sumber_pendapatan');

        return response()->json([
            'success' => true,
            'data' => [
                'total_harian' => (float) $statsHarian->total_harian,
                'total_transaksi' => (int) $statsHarian->total_transaksi,
                'rata_transaksi' => (float) $statsHarian->rata_transaksi,
                'sources_count' => (int) $incomeSourcesCount,
                'current_date' => Carbon::now()->format('d M Y'),
                'total_harian_display' => 'Rp ' . number_format($statsHarian->total_harian, 0, ',', '.'),
                'rata_transaksi_display' => 'Rp ' . number_format($statsHarian->rata_transaksi, 0, ',', '.'),
            ],
        ]);
    }

    public function pengeluaran(Request $request): View|JsonResponse
    {
        $searchQuery = $request->string('search')->toString();
        $period = $request->input('period');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $categoryFilter = $request->input('category');

        $today = Carbon::today();

        $statsHarian = Pengeluaran::whereDate('tanggal', $today)
            ->selectRaw('COALESCE(SUM(jumlah), 0) as total_harian, COUNT(*) as total_transaksi, CASE WHEN COUNT(*) > 0 THEN COALESCE(SUM(jumlah), 0) / COUNT(*) ELSE 0 END as rata_transaksi')
            ->first();

        if (!$statsHarian) {
            $statsHarian = (object) [
                'total_harian' => 0,
                'total_transaksi' => 0,
                'rata_transaksi' => 0,
            ];
        }

        $expenseCategories = KategoriPengeluaran::orderBy('nama_kategori')->get();

        $pengeluaranQuery = Pengeluaran::query()
            ->with(['kategori', 'manajerInput'])
            ->orderByDesc('tanggal');

        if ($searchQuery !== '') {
            $pengeluaranQuery->where(function ($query) use ($searchQuery) {
                $query
                    ->whereHas('kategori', function ($q) use ($searchQuery) {
                        $q->where('nama_kategori', 'like', "%{$searchQuery}%");
                    })
                    ->orWhere('nama_pengeluaran', 'like', "%{$searchQuery}%")
                    ->orWhere('keterangan', 'like', "%{$searchQuery}%")
                    ->orWhereRaw('CAST(jumlah AS CHAR) LIKE ?', ["%{$searchQuery}%"]);
            });
        }

        $hasManualRange = !empty($startDate) || !empty($endDate);

        if (!$hasManualRange && is_string($period) && $period !== '') {
            $now = Carbon::now();

            if ($period === 'today') {
                $startDate = $today->copy()->toDateString();
                $endDate = $today->copy()->toDateString();
            } elseif ($period === 'this_month') {
                $startDate = $now->copy()->startOfMonth()->toDateString();
                $endDate = $now->copy()->endOfMonth()->toDateString();
            } elseif ($period === 'this_year') {
                $startDate = $now->copy()->startOfYear()->toDateString();
                $endDate = $now->copy()->endOfYear()->toDateString();
            }
        }

        if (!empty($startDate)) {
            $pengeluaranQuery->whereDate('tanggal', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $pengeluaranQuery->whereDate('tanggal', '<=', $endDate);
        }

        if (!empty($categoryFilter)) {
            $pengeluaranQuery->where('id_kategori', $categoryFilter);
        }

        $pengeluaranList = $pengeluaranQuery->paginate(30)->withQueryString();

        $currentDate = Carbon::now()->format('d M Y');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'rows' => view('manajer.pengeluaran.partials.table-rows', compact('pengeluaranList'))->render(),
                    'pagination' => (string) $pengeluaranList->links(),
                ],
            ]);
        }

        return view('manajer.pengeluaran.index', compact(
            'statsHarian',
            'expenseCategories',
            'pengeluaranList',
            'searchQuery',
            'startDate',
            'endDate',
            'categoryFilter',
            'currentDate',
            'period'
        ));
    }

    public function pengeluaranStats(): JsonResponse
    {
        $today = Carbon::today();

        $statsHarian = Pengeluaran::whereDate('tanggal', $today)
            ->selectRaw('COALESCE(SUM(jumlah), 0) as total_harian, COUNT(*) as total_transaksi, CASE WHEN COUNT(*) > 0 THEN COALESCE(SUM(jumlah), 0) / COUNT(*) ELSE 0 END as rata_transaksi')
            ->first();

        if (!$statsHarian) {
            $statsHarian = (object) [
                'total_harian' => 0,
                'total_transaksi' => 0,
                'rata_transaksi' => 0,
            ];
        }

        $categoryCount = KategoriPengeluaran::count();

        return response()->json([
            'success' => true,
            'data' => [
                'total_harian' => (float) $statsHarian->total_harian,
                'total_transaksi' => (int) $statsHarian->total_transaksi,
                'rata_transaksi' => (float) $statsHarian->rata_transaksi,
                'category_count' => (int) $categoryCount,
                'current_date' => Carbon::now()->format('d M Y'),
                'total_harian_display' => 'Rp ' . number_format($statsHarian->total_harian, 0, ',', '.'),
                'rata_transaksi_display' => 'Rp ' . number_format($statsHarian->rata_transaksi, 0, ',', '.'),
            ],
        ]);
    }

    public function kategoriPengeluaran(): View
    {
        $categories = KategoriPengeluaran::withCount('pengeluaran')
            ->orderBy('nama_kategori')
            ->get();

        return view('manajer.pengeluaran.kategori', compact('categories'));
    }

    public function storeKategoriPengeluaran(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
        ]);

        $normalizedName = mb_strtolower($data['nama_kategori']);

        $exists = KategoriPengeluaran::whereRaw('LOWER(nama_kategori) = ?', [$normalizedName])->exists();

        if ($exists) {
            $message = 'Kategori pengeluaran sudah ada.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.pengeluaran.kategori')
                ->withInput()
                ->with('error', $message);
        }

        $user = $request->user();

        $kategori = new KategoriPengeluaran();
        $kategori->id_kategori = (string) Str::uuid();
        $kategori->nama_kategori = $data['nama_kategori'];
        $kategori->id_manajer_input = $user?->id_user;

        $kategori->save();

        $totalCategories = KategoriPengeluaran::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori pengeluaran berhasil ditambahkan.',
                'data' => [
                    'id_kategori' => $kategori->id_kategori,
                    'nama_kategori' => $kategori->nama_kategori,
                ],
                'meta' => [
                    'total_categories' => $totalCategories,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pengeluaran.kategori')
            ->with('success', 'Kategori pengeluaran berhasil ditambahkan.');
    }

    public function updateKategoriPengeluaran(Request $request, KategoriPengeluaran $kategori)
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
        ]);

        $normalizedName = mb_strtolower($data['nama_kategori']);

        $exists = KategoriPengeluaran::whereRaw('LOWER(nama_kategori) = ?', [$normalizedName])
            ->where('id_kategori', '!=', $kategori->id_kategori)
            ->exists();

        if ($exists) {
            $message = 'Kategori pengeluaran sudah ada.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.pengeluaran.kategori')
                ->withInput()
                ->with('error', $message);
        }

        $kategori->nama_kategori = $data['nama_kategori'];
        $kategori->id_manajer_update = $request->user()?->id_user;
        $kategori->save();

        $totalCategories = KategoriPengeluaran::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori pengeluaran berhasil diperbarui.',
                'data' => [
                    'id_kategori' => $kategori->id_kategori,
                    'nama_kategori' => $kategori->nama_kategori,
                ],
                'meta' => [
                    'total_categories' => $totalCategories,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pengeluaran.kategori')
            ->with('success', 'Kategori pengeluaran berhasil diperbarui.');
    }

    public function destroyKategoriPengeluaran(Request $request, KategoriPengeluaran $kategori)
    {
        if ($kategori->pengeluaran()->exists()) {
            $message = 'Kategori tidak dapat dihapus karena masih digunakan pada data pengeluaran.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.pengeluaran.kategori')
                ->with('error', $message);
        }

        $id = $kategori->id_kategori;
        $kategori->delete();

        $totalCategories = KategoriPengeluaran::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori pengeluaran berhasil dihapus.',
                'data' => [
                    'id_kategori' => $id,
                ],
                'meta' => [
                    'total_categories' => $totalCategories,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pengeluaran.kategori')
            ->with('success', 'Kategori pengeluaran berhasil dihapus.');
    }

    public function kategoriPendapatan(): View
    {
        $categories = KategoriPendapatan::withCount('pendapatan')
            ->orderBy('nama_kategori')
            ->get();

        return view('manajer.pendapatan.kategori', compact('categories'));
    }

    public function storeKategoriPendapatan(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
        ]);

        $normalizedName = mb_strtolower($data['nama_kategori']);

        $exists = KategoriPendapatan::whereRaw('LOWER(nama_kategori) = ?', [$normalizedName])->exists();

        if ($exists) {
            $message = 'Kategori pendapatan sudah ada.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.pendapatan.kategori')
                ->withInput()
                ->with('error', $message);
        }

        $user = $request->user();

        $kategori = new KategoriPendapatan();
        $kategori->id_kategori = (string) Str::uuid();
        $kategori->nama_kategori = $data['nama_kategori'];
        $kategori->id_manajer_input = $user?->id_user;

        $kategori->save();

        $totalCategories = KategoriPendapatan::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori pendapatan berhasil ditambahkan.',
                'data' => [
                    'id_kategori' => $kategori->id_kategori,
                    'nama_kategori' => $kategori->nama_kategori,
                ],
                'meta' => [
                    'total_categories' => $totalCategories,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pendapatan.kategori')
            ->with('success', 'Kategori pendapatan berhasil ditambahkan.');
    }

    public function updateKategoriPendapatan(Request $request, KategoriPendapatan $kategori)
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
        ]);

        $normalizedName = mb_strtolower($data['nama_kategori']);

        $exists = KategoriPendapatan::whereRaw('LOWER(nama_kategori) = ?', [$normalizedName])
            ->where('id_kategori', '!=', $kategori->id_kategori)
            ->exists();

        if ($exists) {
            $message = 'Kategori pendapatan sudah ada.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.pendapatan.kategori')
                ->withInput()
                ->with('error', $message);
        }

        $kategori->nama_kategori = $data['nama_kategori'];
        $kategori->id_manajer_update = $request->user()?->id_user;
        $kategori->save();

        $totalCategories = KategoriPendapatan::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori pendapatan berhasil diperbarui.',
                'data' => [
                    'id_kategori' => $kategori->id_kategori,
                    'nama_kategori' => $kategori->nama_kategori,
                ],
                'meta' => [
                    'total_categories' => $totalCategories,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pendapatan.kategori')
            ->with('success', 'Kategori pendapatan berhasil diperbarui.');
    }

    public function destroyKategoriPendapatan(Request $request, KategoriPendapatan $kategori)
    {
        if ($kategori->pendapatan()->exists()) {
            $message = 'Kategori tidak dapat dihapus karena masih digunakan pada data pendapatan.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.pendapatan.kategori')
                ->with('error', $message);
        }

        $id = $kategori->id_kategori;
        $kategori->delete();

        $totalCategories = KategoriPendapatan::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori pendapatan berhasil dihapus.',
                'data' => [
                    'id_kategori' => $id,
                ],
                'meta' => [
                    'total_categories' => $totalCategories,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pendapatan.kategori')
            ->with('success', 'Kategori pendapatan berhasil dihapus.');
    }

    public function kategoriMenu(): View
    {
        $categories = KategoriMenu::withCount('menu')
            ->orderBy('nama_kategori')
            ->get();

        return view('manajer.menu.kategori', compact('categories'));
    }

    public function storeKategoriMenu(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
        ]);

        $normalizedName = mb_strtolower($data['nama_kategori']);

        $exists = KategoriMenu::whereRaw('LOWER(nama_kategori) = ?', [$normalizedName])->exists();

        if ($exists) {
            $message = 'Kategori menu sudah ada.';
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.menu.kategori')
                ->withInput()
                ->with('error', $message);
        }

        $user = $request->user();

        $kategori = new KategoriMenu();
        $kategori->id_kategori = (string) Str::uuid();
        $kategori->nama_kategori = $data['nama_kategori'];
        $kategori->id_manajer_input = $user?->id_user;

        $kategori->save();

        $totalCategories = KategoriMenu::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori menu berhasil ditambahkan.',
                'data' => [
                    'id_kategori' => $kategori->id_kategori,
                    'nama_kategori' => $kategori->nama_kategori,
                ],
                'meta' => [
                    'total_categories' => $totalCategories,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.menu.kategori')
            ->with('success', 'Kategori menu berhasil ditambahkan.');
    }

    public function updateKategoriMenu(Request $request, KategoriMenu $kategori)
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
        ]);

        $normalizedName = mb_strtolower($data['nama_kategori']);

        $exists = KategoriMenu::whereRaw('LOWER(nama_kategori) = ?', [$normalizedName])
            ->where('id_kategori', '!=', $kategori->id_kategori)
            ->exists();

        if ($exists) {
            $message = 'Kategori menu sudah ada.';
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.menu.kategori')
                ->withInput()
                ->with('error', $message);
        }

        $kategori->nama_kategori = $data['nama_kategori'];
        $kategori->id_manajer_update = $request->user()?->id_user;
        $kategori->save();

        $totalCategories = KategoriMenu::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori menu berhasil diperbarui.',
                'data' => [
                    'id_kategori' => $kategori->id_kategori,
                    'nama_kategori' => $kategori->nama_kategori,
                ],
                'meta' => [
                    'total_categories' => $totalCategories,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.menu.kategori')
            ->with('success', 'Kategori menu berhasil diperbarui.');
    }

    public function destroyKategoriMenu(Request $request, KategoriMenu $kategori)
    {
        if ($kategori->menu()->exists()) {
            $message = 'Kategori tidak dapat dihapus karena masih digunakan pada data menu.';
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.menu.kategori')
                ->with('error', $message);
        }

        $id = $kategori->id_kategori;
        $kategori->delete();

        $totalCategories = KategoriMenu::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori menu berhasil dihapus.',
                'data' => [
                    'id_kategori' => $id,
                ],
                'meta' => [
                    'total_categories' => $totalCategories,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.menu.kategori')
            ->with('success', 'Kategori menu berhasil dihapus.');
    }

    public function createPendapatan(Request $request): View
    {
        $incomeCategories = KategoriPendapatan::orderBy('nama_kategori')->get();
        $defaultDateTime = Carbon::now()->format('Y-m-d\TH:i');

        return view('manajer.pendapatan.create', compact(
            'incomeCategories',
            'defaultDateTime'
        ));
    }

    public function editPendapatan(Pendapatan $pendapatan): View
    {
        $incomeCategories = KategoriPendapatan::orderBy('nama_kategori')->get();

        return view('manajer.pendapatan.edit', compact(
            'pendapatan',
            'incomeCategories'
        ));
    }

    public function showPendapatan(Pendapatan $pendapatan): View
    {
        $pendapatan->load(['manajerInput', 'manajerUpdate']);

        return view('manajer.pendapatan.show', compact('pendapatan'));
    }

    public function storePendapatan(Request $request)
    {
        $data = $request->validate([
            'id_kategori' => ['nullable', 'string', 'exists:kategori_pendapatan,id_kategori'],
            'sumber_pendapatan' => ['required', 'string', 'max:100'],
            'jumlah_pendapatan' => ['required', 'numeric', 'min:0'],
            'tanggal_pendapatan' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
            'foto_bukti' => ['nullable', 'image', 'max:5120'],
        ]);

        $user = $request->user();

        $pendapatan = new Pendapatan();
        $pendapatan->id_pendapatan = (string) Str::uuid();
        $pendapatan->id_kategori = $data['id_kategori'] ?? null;
        $pendapatan->sumber_pendapatan = $data['sumber_pendapatan'];
        $pendapatan->jumlah_pendapatan = $data['jumlah_pendapatan'];
        $pendapatan->tanggal_pendapatan = Carbon::parse($data['tanggal_pendapatan']);
        $pendapatan->keterangan = $data['keterangan'] ?? null;
        $pendapatan->id_manajer_input = $user?->id_user;

        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');
            $filename = 'pendapatan_' . now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('pendapatan', $filename, 'public');
            $pendapatan->foto_bukti = $filename;
        }

        $pendapatan->save();

        $message = 'Data pendapatan berhasil ditambahkan.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_pendapatan' => $pendapatan->id_pendapatan,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pendapatan')
            ->with('success', $message);
    }

    public function updatePendapatan(Request $request, Pendapatan $pendapatan)
    {
        $data = $request->validate([
            'id_kategori' => ['nullable', 'string', 'exists:kategori_pendapatan,id_kategori'],
            'sumber_pendapatan' => ['required', 'string', 'max:100'],
            'jumlah_pendapatan' => ['required', 'numeric', 'min:0'],
            'tanggal_pendapatan' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
            'foto_bukti' => ['nullable', 'image', 'max:5120'],
        ]);

        $user = $request->user();

        $pendapatan->id_kategori = $data['id_kategori'] ?? null;
        $pendapatan->sumber_pendapatan = $data['sumber_pendapatan'];
        $pendapatan->jumlah_pendapatan = $data['jumlah_pendapatan'];
        $pendapatan->tanggal_pendapatan = Carbon::parse($data['tanggal_pendapatan']);
        $pendapatan->keterangan = $data['keterangan'] ?? null;
        $pendapatan->id_manajer_update = $user?->id_user;

        if ($request->hasFile('foto_bukti')) {
            if ($pendapatan->foto_bukti) {
                Storage::disk('public')->delete('pendapatan/' . $pendapatan->foto_bukti);
            }

            $file = $request->file('foto_bukti');
            $filename = 'pendapatan_' . now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('pendapatan', $filename, 'public');
            $pendapatan->foto_bukti = $filename;
        }

        $pendapatan->save();

        $message = 'Data pendapatan berhasil diperbarui.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_pendapatan' => $pendapatan->id_pendapatan,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pendapatan')
            ->with('success', $message);
    }

    public function destroyPendapatan(Request $request, Pendapatan $pendapatan)
    {
        if ($pendapatan->foto_bukti) {
            Storage::disk('public')->delete('pendapatan/' . $pendapatan->foto_bukti);
        }

        $id = $pendapatan->id_pendapatan;

        $pendapatan->delete();

        $message = 'Data pendapatan berhasil dihapus.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_pendapatan' => $id,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pendapatan')
            ->with('success', $message);
    }

    public function createPengeluaran(Request $request): View
    {
        $expenseCategories = KategoriPengeluaran::orderBy('nama_kategori')->get();

        $defaultDateTime = Carbon::now()->format('Y-m-d\TH:i');

        return view('manajer.pengeluaran.create', compact(
            'expenseCategories',
            'defaultDateTime'
        ));
    }

    public function editPengeluaran(Pengeluaran $pengeluaran): View
    {
        $expenseCategories = KategoriPengeluaran::orderBy('nama_kategori')->get();

        return view('manajer.pengeluaran.edit', compact(
            'pengeluaran',
            'expenseCategories'
        ));
    }

    public function showPengeluaran(Pengeluaran $pengeluaran): View
    {
        $pengeluaran->load(['kategori', 'manajerInput', 'manajerUpdate']);

        return view('manajer.pengeluaran.show', compact('pengeluaran'));
    }

    public function storePengeluaran(Request $request)
    {
        $data = $request->validate([
            'id_kategori' => ['required', 'string', 'exists:kategori_pengeluaran,id_kategori'],
            'nama_pengeluaran' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'numeric', 'min:0'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
            'foto_bukti' => ['nullable', 'image', 'max:5120'],
        ]);

        $user = $request->user();

        $pengeluaran = new Pengeluaran();
        $pengeluaran->id_pengeluaran = (string) Str::uuid();
        $pengeluaran->id_kategori = $data['id_kategori'];
        $pengeluaran->nama_pengeluaran = $data['nama_pengeluaran'];
        $pengeluaran->jumlah = $data['jumlah'];
        $pengeluaran->tanggal = Carbon::parse($data['tanggal']);
        $pengeluaran->tanggal_terjadi = $pengeluaran->tanggal;
        $pengeluaran->keterangan = $data['keterangan'] ?? null;
        $pengeluaran->id_manajer_input = $user?->id_user;

        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');
            $filename = 'pengeluaran_' . now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('pengeluaran', $filename, 'public');
            $pengeluaran->foto_bukti = $filename;
        }

        $pengeluaran->save();

        $message = 'Data pengeluaran berhasil ditambahkan.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_pengeluaran' => $pengeluaran->id_pengeluaran,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pengeluaran')
            ->with('success', $message);
    }

    public function updatePengeluaran(Request $request, Pengeluaran $pengeluaran)
    {
        $data = $request->validate([
            'id_kategori' => ['required', 'string', 'exists:kategori_pengeluaran,id_kategori'],
            'nama_pengeluaran' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'numeric', 'min:0'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
            'foto_bukti' => ['nullable', 'image', 'max:5120'],
        ]);

        $user = $request->user();

        $pengeluaran->id_kategori = $data['id_kategori'];
        $pengeluaran->nama_pengeluaran = $data['nama_pengeluaran'];
        $pengeluaran->jumlah = $data['jumlah'];
        $pengeluaran->tanggal = Carbon::parse($data['tanggal']);
        $pengeluaran->tanggal_terjadi = $pengeluaran->tanggal;
        $pengeluaran->keterangan = $data['keterangan'] ?? null;
        $pengeluaran->id_manajer_update = $user?->id_user;

        if ($request->hasFile('foto_bukti')) {
            if ($pengeluaran->foto_bukti) {
                Storage::disk('public')->delete('pengeluaran/' . $pengeluaran->foto_bukti);
            }

            $file = $request->file('foto_bukti');
            $filename = 'pengeluaran_' . now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('pengeluaran', $filename, 'public');
            $pengeluaran->foto_bukti = $filename;
        }

        $pengeluaran->save();

        $pengeluaran->load(['kategori', 'manajerInput']);

        $message = 'Data pengeluaran berhasil diperbarui.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_pengeluaran' => $pengeluaran->id_pengeluaran,
                    'tanggal_display' => optional($pengeluaran->tanggal)->locale('id')->translatedFormat('l, d M Y H:i'),
                    'tanggal_raw' => optional($pengeluaran->tanggal)->format('Y-m-d\\TH:i'),
                    'nama_pengeluaran' => $pengeluaran->nama_pengeluaran,
                    'kategori_id' => $pengeluaran->id_kategori,
                    'kategori_nama' => optional($pengeluaran->kategori)->nama_kategori,
                    'jumlah' => $pengeluaran->jumlah,
                    'jumlah_display' => 'Rp ' . number_format($pengeluaran->jumlah, 0, ',', '.'),
                    'keterangan' => $pengeluaran->keterangan,
                    'input_by' => optional($pengeluaran->manajerInput)->full_name,
                    'foto_bukti_url' => $pengeluaran->foto_bukti_url,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pengeluaran')
            ->with('success', $message);
    }

    public function destroyPengeluaran(Request $request, Pengeluaran $pengeluaran)
    {
        if ($pengeluaran->foto_bukti) {
            Storage::disk('public')->delete('pengeluaran/' . $pengeluaran->foto_bukti);
        }

        $id = $pengeluaran->id_pengeluaran;

        $pengeluaran->delete();

        $message = 'Data pengeluaran berhasil dihapus.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_pengeluaran' => $id,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pengeluaran')
            ->with('success', $message);
    }

    public function laporanKeuangan(): View
    {
        return view('manajer.laporan-keuangan');
    }

    public function rekapLabaRugi(): View
    {
        return view('manajer.rekap-laba-rugi');
    }

    public function userProfitShare(): View
    {
        return view('manajer.user-profit-share');
    }

    public function supplier(): View
    {
        return view('manajer.supplier');
    }

    public function karyawan(Request $request): View|JsonResponse
    {
        $searchQuery = $request->string('search')->toString();
        $jabatanFilter = $request->input('jabatan');

        $statsKaryawan = [
            'total_karyawan' => Karyawan::count(),
            'aktif' => Karyawan::where('status_aktif', 1)->count(),
            'non_aktif' => Karyawan::where('status_aktif', 0)->count(),
            'total_jabatan' => Karyawan::distinct('id_jabatan')->count('id_jabatan'),
        ];

        $jabatanList = Jabatan::orderBy('nama_jabatan')->get();

        $karyawanQuery = Karyawan::query()
            ->with(['jabatan', 'shifts'])
            ->orderBy('nama');

        if ($searchQuery !== '') {
            $karyawanQuery->where(function ($query) use ($searchQuery) {
                $query
                    ->where('nama', 'like', "%{$searchQuery}%")
                    ->orWhereHas('jabatan', function ($q) use ($searchQuery) {
                        $q->where('nama_jabatan', 'like', "%{$searchQuery}%");
                    })
                    ->orWhereRaw('CAST(gaji_pokok AS CHAR) LIKE ?', ["%{$searchQuery}%"]);
            });
        }

        if (!empty($jabatanFilter)) {
            $karyawanQuery->where('id_jabatan', $jabatanFilter);
        }

        $karyawanList = $karyawanQuery->paginate(30)->withQueryString();
        $currentDate = Carbon::now()->format('d M Y');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'rows' => view('manajer.karyawan.partials.table-rows', compact('karyawanList'))->render(),
                    'pagination' => (string) $karyawanList->links(),
                    'stats' => [
                        'total_karyawan' => (int) ($statsKaryawan['total_karyawan'] ?? 0),
                        'aktif' => (int) ($statsKaryawan['aktif'] ?? 0),
                        'non_aktif' => (int) ($statsKaryawan['non_aktif'] ?? 0),
                        'total_jabatan' => (int) ($statsKaryawan['total_jabatan'] ?? 0),
                        'current_date' => $currentDate,
                    ],
                ],
            ]);
        }

        return view('manajer.karyawan.index', compact(
            'statsKaryawan',
            'karyawanList',
            'jabatanList',
            'searchQuery',
            'jabatanFilter',
            'currentDate'
        ));
    }

    public function createKaryawan(): View
    {
        $jabatanList = Jabatan::orderBy('nama_jabatan')->get();

        return view('manajer.karyawan.create', compact('jabatanList'));
    }

    public function editKaryawan(Karyawan $karyawan): View
    {
        $jabatanList = Jabatan::orderBy('nama_jabatan')->get();

        return view('manajer.karyawan.edit', compact('karyawan', 'jabatanList'));
    }

    public function storeKaryawan(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:15'],
            'email' => ['nullable', 'email', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'id_jabatan' => ['nullable', 'string', 'exists:jabatan,id_jabatan'],
            'status_aktif' => ['nullable'],
            'foto_profil' => ['nullable', 'image', 'max:5120'],
        ]);

        $user = $request->user();

        $karyawan = new Karyawan();
        $karyawan->id_karyawan = 'KRY' . Carbon::now()->format('YmdHis') . random_int(100, 999);
        $karyawan->nama = $data['nama'];
        $karyawan->no_hp = $data['no_hp'] ?? null;
        $karyawan->email = $data['email'] ?? null;
        $karyawan->alamat = $data['alamat'] ?? null;
        $karyawan->id_jabatan = $data['id_jabatan'] ?? null;
        $karyawan->status_aktif = $request->boolean('status_aktif');
        $karyawan->id_manajer_input = $user?->id_user;
        $karyawan->tanggal_bergabung = Carbon::now();
        $karyawan->created_at = Carbon::now();
        $karyawan->update_at = Carbon::now();

        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');
            $filename = 'karyawan_' . now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('karyawan', $filename, 'public');
            $karyawan->poto_profile = $filename;
        }

        $karyawan->save();

        $message = 'Data karyawan berhasil ditambahkan.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_karyawan' => $karyawan->id_karyawan,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.karyawan')
            ->with('success', $message);
    }

    public function updateKaryawan(Request $request, Karyawan $karyawan)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:15'],
            'email' => ['nullable', 'email', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'id_jabatan' => ['nullable', 'string', 'exists:jabatan,id_jabatan'],
            'status_aktif' => ['nullable'],
            'foto_profil' => ['nullable', 'image', 'max:5120'],
        ]);

        $user = $request->user();

        $karyawan->nama = $data['nama'];
        $karyawan->no_hp = $data['no_hp'] ?? null;
        $karyawan->email = $data['email'] ?? null;
        $karyawan->alamat = $data['alamat'] ?? null;
        $karyawan->id_jabatan = $data['id_jabatan'] ?? null;
        $karyawan->status_aktif = $request->boolean('status_aktif');
        $karyawan->id_manajer_update = $user?->id_user;
        $karyawan->update_at = Carbon::now();

        if ($request->hasFile('foto_profil')) {
            if ($karyawan->poto_profile && Storage::disk('public')->exists('karyawan/' . $karyawan->poto_profile)) {
                Storage::disk('public')->delete('karyawan/' . $karyawan->poto_profile);
            }

            $file = $request->file('foto_profil');
            $filename = 'karyawan_' . now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('karyawan', $filename, 'public');
            $karyawan->poto_profile = $filename;
        }

        $karyawan->save();

        $message = 'Data karyawan berhasil diperbarui.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_karyawan' => $karyawan->id_karyawan,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.karyawan')
            ->with('success', $message);
    }

    public function destroyKaryawan(Request $request, Karyawan $karyawan)
    {
        if ($karyawan->poto_profile && Storage::disk('public')->exists('karyawan/' . $karyawan->poto_profile)) {
            Storage::disk('public')->delete('karyawan/' . $karyawan->poto_profile);
        }

        $id = $karyawan->id_karyawan;

        $karyawan->delete();

        $message = 'Data karyawan berhasil dihapus.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_karyawan' => $id,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.karyawan')
            ->with('success', $message);
    }

    public function showKaryawan(Karyawan $karyawan): View
    {
        $karyawan->load(['jabatan', 'manajerInput', 'manajerUpdate', 'shifts']);

        $rawShifts = $karyawan->shifts()
            ->orderBy('nama_shift')
            ->orderBy('jam_masuk')
            ->orderBy('hari')
            ->get();

        $shiftGroups = $rawShifts
            ->groupBy(function (ShiftKaryawan $shift) {
                return implode('|', [
                    $shift->nama_shift,
                    $shift->jam_masuk instanceof \DateTimeInterface ? $shift->jam_masuk->format('H:i:s') : (string) $shift->jam_masuk,
                    $shift->jam_keluar instanceof \DateTimeInterface ? $shift->jam_keluar->format('H:i:s') : (string) $shift->jam_keluar,
                    (string) $shift->keterangan_shift,
                ]);
            })
            ->map(function ($items) {
                $first = $items->first();

                $hariDisplay = $items
                    ->pluck('hari')
                    ->unique()
                    ->map(function ($hari) {
                        return ucfirst($hari);
                    })
                    ->join(', ');

                $first->hari_display = $hariDisplay;

                return $first;
            })
            ->values();

        return view('manajer.karyawan.show', compact('karyawan', 'shiftGroups'));
    }

    public function editKaryawanShifts(Karyawan $karyawan): View
    {
        $karyawan->load('shifts');

        $rawShiftList = ShiftKaryawan::orderBy('nama_shift')
            ->orderBy('jam_masuk')
            ->orderBy('hari')
            ->get();

        $assignedShiftIds = $karyawan->shifts()
            ->pluck('shift_karyawan.id_shift')
            ->all();

        $shiftGroups = $rawShiftList
            ->groupBy(function (ShiftKaryawan $shift) {
                return implode('|', [
                    $shift->nama_shift,
                    $shift->jam_masuk instanceof \DateTimeInterface ? $shift->jam_masuk->format('H:i:s') : (string) $shift->jam_masuk,
                    $shift->jam_keluar instanceof \DateTimeInterface ? $shift->jam_keluar->format('H:i:s') : (string) $shift->jam_keluar,
                    (string) $shift->keterangan_shift,
                ]);
            })
            ->map(function ($items) use ($assignedShiftIds) {
                $first = $items->first();

                $hariDisplay = $items
                    ->pluck('hari')
                    ->unique()
                    ->map(function ($hari) {
                        return ucfirst($hari);
                    })
                    ->join(', ');

                $ids = $items->pluck('id_shift')->all();

                $first->hari_display = $hariDisplay;
                $first->group_shift_ids = $ids;
                $first->is_selected = count(array_intersect($ids, $assignedShiftIds)) > 0;

                return $first;
            })
            ->values();

        return view('manajer.karyawan.shifts', compact('karyawan', 'shiftGroups'));
    }

    public function updateKaryawanShifts(Request $request, Karyawan $karyawan): RedirectResponse
    {
        $data = $request->validate([
            'shift_ids' => ['nullable', 'array'],
            'shift_ids.*' => ['string', 'exists:shift_karyawan,id_shift'],
        ]);

        $selectedShiftIds = $data['shift_ids'] ?? [];

        $allSelectedShiftIds = [];

        foreach (array_unique($selectedShiftIds) as $id) {
            $shift = ShiftKaryawan::find($id);
            if (!$shift) {
                continue;
            }

            $jamMasuk = $shift->jam_masuk instanceof \DateTimeInterface
                ? $shift->jam_masuk->format('H:i:s')
                : (string) $shift->jam_masuk;

            $jamKeluar = $shift->jam_keluar instanceof \DateTimeInterface
                ? $shift->jam_keluar->format('H:i:s')
                : (string) $shift->jam_keluar;

            $groupIds = ShiftKaryawan::query()
                ->where('nama_shift', $shift->nama_shift)
                ->whereTime('jam_masuk', $jamMasuk)
                ->whereTime('jam_keluar', $jamKeluar)
                ->when($shift->keterangan_shift === null,
                    function ($q) {
                        return $q->whereNull('keterangan_shift');
                    },
                    function ($q) use ($shift) {
                        return $q->where('keterangan_shift', $shift->keterangan_shift);
                    }
                )
                ->pluck('id_shift')
                ->all();

            $allSelectedShiftIds = array_merge($allSelectedShiftIds, $groupIds);
        }

        $allSelectedShiftIds = array_values(array_unique($allSelectedShiftIds));

        $karyawan->shifts()->sync($allSelectedShiftIds);

        return redirect()
            ->route('manajer.karyawan.show', $karyawan)
            ->with('success', 'Shift karyawan berhasil diperbarui.');
    }

    public function shiftKaryawan(Request $request): View
    {
        $search = $request->string('search')->toString();
        $hariFilter = $request->input('hari');

        $baseQuery = ShiftKaryawan::withCount('karyawans');

        if ($search !== '') {
            $baseQuery->where(function ($query) use ($search) {
                $query
                    ->where('nama_shift', 'like', "%{$search}%")
                    ->orWhere('keterangan_shift', 'like', "%{$search}%");
            });
        }

        if (!empty($hariFilter)) {
            $baseQuery->where('hari', $hariFilter);
        }

        $rawShiftList = $baseQuery
            ->orderBy('nama_shift')
            ->orderBy('jam_masuk')
            ->orderBy('hari')
            ->get();

        $shiftList = $rawShiftList
            ->groupBy(function (ShiftKaryawan $shift) {
                return implode('|', [
                    $shift->nama_shift,
                    $shift->jam_masuk instanceof \DateTimeInterface ? $shift->jam_masuk->format('H:i:s') : (string) $shift->jam_masuk,
                    $shift->jam_keluar instanceof \DateTimeInterface ? $shift->jam_keluar->format('H:i:s') : (string) $shift->jam_keluar,
                    (string) $shift->keterangan_shift,
                ]);
            })
            ->map(function ($items) {
                $first = $items->first();

                $hariDisplay = $items
                    ->pluck('hari')
                    ->unique()
                    ->map(function ($hari) {
                        return ucfirst($hari);
                    })
                    ->join(', ');

                $first->hari_display = $hariDisplay;
                // Karena semua baris dalam grup mempunyai relasi karyawan yang sama,
                // cukup ambil jumlah karyawan dari salah satu baris (bukan dijumlahkan per hari).
                $first->karyawans_count = $items->max('karyawans_count');

                return $first;
            })
            ->values();

        $totalShiftRows = ShiftKaryawan::count();
        $totalGroupedShifts = $shiftList->count();
        $totalKaryawanLinked = $shiftList->sum(function ($item) {
            return (int) ($item->karyawans_count ?? 0);
        });

        $hariOptions = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'rows' => view('manajer.shift-karyawan.partials.table-rows', compact('shiftList', 'hariOptions'))->render(),
                    'stats' => [
                        'total_shift_rows' => (int) $totalShiftRows,
                        'total_grouped_shifts' => (int) $totalGroupedShifts,
                        'total_karyawan_linked' => (int) $totalKaryawanLinked,
                    ],
                ],
            ]);
        }

        return view('manajer.shift-karyawan.index', compact(
            'shiftList',
            'search',
            'hariFilter',
            'totalShiftRows',
            'totalGroupedShifts',
            'totalKaryawanLinked',
            'hariOptions'
        ));
    }

    public function createShiftKaryawan(): View
    {
        return view('manajer.shift-karyawan.create');
    }

    public function storeShiftKaryawan(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'nama_shift' => ['required', 'string', 'max:100'],
            'hari' => ['required', 'array', 'min:1'],
            'hari.*' => ['string', 'in:senin,selasa,rabu,kamis,jumat,sabtu,minggu'],
            'jam_masuk' => ['required', 'date_format:H:i'],
            'jam_keluar' => ['required', 'date_format:H:i', 'after:jam_masuk'],
            'keterangan_shift' => ['nullable', 'string'],
            'tanggal_terjadi' => ['nullable', 'date'],
        ]);

        $user = $request->user();

        $createdShifts = [];

        foreach ($data['hari'] as $hari) {
            $shift = new ShiftKaryawan();
            $shift->id_shift = (string) Str::uuid();
            $shift->nama_shift = $data['nama_shift'];
            $shift->hari = $hari;
            $shift->jam_masuk = $data['jam_masuk'];
            $shift->jam_keluar = $data['jam_keluar'];
            $shift->keterangan_shift = $data['keterangan_shift'] ?? null;
            $shift->tanggal_terjadi = $data['tanggal_terjadi'] ?? null;
            $shift->id_manajer_input = $user?->id_user;
            $shift->save();

            $createdShifts[] = $shift;
        }

        $message = 'Shift karyawan berhasil ditambahkan.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'total' => count($createdShifts),
                ],
            ]);
        }

        return redirect()
            ->route('manajer.shift-karyawan')
            ->with('success', $message);
    }

    public function editShiftKaryawan(ShiftKaryawan $shift): View
    {
        $jamMasuk = $shift->jam_masuk instanceof \DateTimeInterface
            ? $shift->jam_masuk->format('H:i:s')
            : (string) $shift->jam_masuk;

        $jamKeluar = $shift->jam_keluar instanceof \DateTimeInterface
            ? $shift->jam_keluar->format('H:i:s')
            : (string) $shift->jam_keluar;

        $groupQuery = ShiftKaryawan::query()
            ->where('nama_shift', $shift->nama_shift)
            ->whereTime('jam_masuk', $jamMasuk)
            ->whereTime('jam_keluar', $jamKeluar);

        if ($shift->keterangan_shift === null) {
            $groupQuery->whereNull('keterangan_shift');
        } else {
            $groupQuery->where('keterangan_shift', $shift->keterangan_shift);
        }

        $groupShifts = $groupQuery->get();
        $selectedDays = $groupShifts->pluck('hari')->unique()->values()->all();

        $hariOptions = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];

        return view('manajer.shift-karyawan.edit', compact(
            'shift',
            'selectedDays',
            'hariOptions'
        ));
    }

    public function editShiftKaryawanMembers(ShiftKaryawan $shift): View
    {
        $shift->loadCount('karyawans');
        $karyawanList = Karyawan::where('status_aktif', true)
            ->orderBy('nama')
            ->get();

        $jamMasuk = $shift->jam_masuk instanceof \DateTimeInterface
            ? $shift->jam_masuk->format('H:i:s')
            : (string) $shift->jam_masuk;

        $jamKeluar = $shift->jam_keluar instanceof \DateTimeInterface
            ? $shift->jam_keluar->format('H:i:s')
            : (string) $shift->jam_keluar;

        $groupQuery = ShiftKaryawan::query()
            ->where('nama_shift', $shift->nama_shift)
            ->whereTime('jam_masuk', $jamMasuk)
            ->whereTime('jam_keluar', $jamKeluar);

        if ($shift->keterangan_shift === null) {
            $groupQuery->whereNull('keterangan_shift');
        } else {
            $groupQuery->where('keterangan_shift', $shift->keterangan_shift);
        }

        $groupShifts = $groupQuery->get();
        $groupShiftIds = $groupShifts->pluck('id_shift')->all();

        $selectedKaryawanIds = [];

        if (!empty($groupShiftIds)) {
            $selectedKaryawanIds = DB::table('karyawan_shift')
                ->whereIn('id_shift', $groupShiftIds)
                ->distinct()
                ->pluck('id_karyawan')
                ->all();
        }

        return view('manajer.shift-karyawan.karyawan', compact(
            'shift',
            'karyawanList',
            'selectedKaryawanIds'
        ));
    }

    public function updateShiftKaryawanMembers(Request $request, ShiftKaryawan $shift): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'karyawan_ids' => ['nullable', 'array'],
            'karyawan_ids.*' => ['string', 'exists:karyawan,id_karyawan'],
        ]);

        $ids = $data['karyawan_ids'] ?? [];

        $jamMasuk = $shift->jam_masuk instanceof \DateTimeInterface
            ? $shift->jam_masuk->format('H:i:s')
            : (string) $shift->jam_masuk;

        $jamKeluar = $shift->jam_keluar instanceof \DateTimeInterface
            ? $shift->jam_keluar->format('H:i:s')
            : (string) $shift->jam_keluar;

        $groupQuery = ShiftKaryawan::query()
            ->where('nama_shift', $shift->nama_shift)
            ->whereTime('jam_masuk', $jamMasuk)
            ->whereTime('jam_keluar', $jamKeluar);

        if ($shift->keterangan_shift === null) {
            $groupQuery->whereNull('keterangan_shift');
        } else {
            $groupQuery->where('keterangan_shift', $shift->keterangan_shift);
        }

        $groupShifts = $groupQuery->get();

        foreach ($groupShifts as $item) {
            $item->karyawans()->sync($ids);
        }

        $message = 'Relasi shift dan karyawan berhasil diperbarui.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_shift' => $shift->id_shift,
                    'total_karyawans' => count($ids),
                ],
            ]);
        }

        return redirect()
            ->route('manajer.shift-karyawan')
            ->with('success', $message);
    }

    public function updateShiftKaryawan(Request $request, ShiftKaryawan $shift): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'nama_shift' => ['required', 'string', 'max:100'],
            'hari' => ['required', 'array', 'min:1'],
            'hari.*' => ['string', 'in:senin,selasa,rabu,kamis,jumat,sabtu,minggu'],
            'jam_masuk' => ['required', 'date_format:H:i'],
            'jam_keluar' => ['required', 'date_format:H:i', 'after:jam_masuk'],
            'keterangan_shift' => ['nullable', 'string'],
            'tanggal_terjadi' => ['nullable', 'date'],
        ]);

        $user = $request->user();

        $jamMasukOld = $shift->jam_masuk instanceof \DateTimeInterface
            ? $shift->jam_masuk->format('H:i:s')
            : (string) $shift->jam_masuk;

        $jamKeluarOld = $shift->jam_keluar instanceof \DateTimeInterface
            ? $shift->jam_keluar->format('H:i:s')
            : (string) $shift->jam_keluar;

        $groupQuery = ShiftKaryawan::query()
            ->where('nama_shift', $shift->nama_shift)
            ->whereTime('jam_masuk', $jamMasukOld)
            ->whereTime('jam_keluar', $jamKeluarOld);

        if ($shift->keterangan_shift === null) {
            $groupQuery->whereNull('keterangan_shift');
        } else {
            $groupQuery->where('keterangan_shift', $shift->keterangan_shift);
        }

        $groupShifts = $groupQuery->get();
        $oldDays = $groupShifts->pluck('hari')->unique()->values()->all();
        $newDays = array_values(array_unique($data['hari']));

        $daysToKeep = array_values(array_intersect($oldDays, $newDays));
        $daysToAdd = array_values(array_diff($newDays, $oldDays));
        $daysToDelete = array_values(array_diff($oldDays, $newDays));

        $groupShiftIds = $groupShifts->pluck('id_shift')->all();
        $currentKaryawanIds = [];

        if (!empty($groupShiftIds)) {
            $currentKaryawanIds = DB::table('karyawan_shift')
                ->whereIn('id_shift', $groupShiftIds)
                ->distinct()
                ->pluck('id_karyawan')
                ->all();
        }

        foreach ($groupShifts as $item) {
            if (in_array($item->hari, $daysToDelete, true)) {
                $item->karyawans()->detach();
                $item->delete();
                continue;
            }

            if (in_array($item->hari, $daysToKeep, true)) {
                $item->nama_shift = $data['nama_shift'];
                $item->jam_masuk = $data['jam_masuk'];
                $item->jam_keluar = $data['jam_keluar'];
                $item->keterangan_shift = $data['keterangan_shift'] ?? null;
                $item->tanggal_terjadi = $data['tanggal_terjadi'] ?? null;
                $item->id_manajer_update = $user?->id_user;
                $item->save();
            }
        }

        foreach ($daysToAdd as $hari) {
            $newShift = new ShiftKaryawan();
            $newShift->id_shift = (string) Str::uuid();
            $newShift->nama_shift = $data['nama_shift'];
            $newShift->hari = $hari;
            $newShift->jam_masuk = $data['jam_masuk'];
            $newShift->jam_keluar = $data['jam_keluar'];
            $newShift->keterangan_shift = $data['keterangan_shift'] ?? null;
            $newShift->tanggal_terjadi = $data['tanggal_terjadi'] ?? null;
            $newShift->id_manajer_input = $user?->id_user;
            $newShift->save();

            if (!empty($currentKaryawanIds)) {
                $newShift->karyawans()->sync($currentKaryawanIds);
            }
        }

        $message = 'Shift karyawan berhasil diperbarui.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'group_nama_shift' => $data['nama_shift'],
                    'hari' => $newDays,
                    'jam_masuk' => $data['jam_masuk'],
                    'jam_keluar' => $data['jam_keluar'],
                    'keterangan_shift' => $data['keterangan_shift'] ?? null,
                    'tanggal_terjadi' => $data['tanggal_terjadi'] ?? null,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.shift-karyawan')
            ->with('success', $message);
    }

    public function destroyShiftKaryawan(Request $request, ShiftKaryawan $shift): RedirectResponse|JsonResponse
    {
        $jamMasuk = $shift->jam_masuk instanceof \DateTimeInterface
            ? $shift->jam_masuk->format('H:i:s')
            : (string) $shift->jam_masuk;

        $jamKeluar = $shift->jam_keluar instanceof \DateTimeInterface
            ? $shift->jam_keluar->format('H:i:s')
            : (string) $shift->jam_keluar;

        $groupQuery = ShiftKaryawan::query()
            ->where('nama_shift', $shift->nama_shift)
            ->whereTime('jam_masuk', $jamMasuk)
            ->whereTime('jam_keluar', $jamKeluar);

        if ($shift->keterangan_shift === null) {
            $groupQuery->whereNull('keterangan_shift');
        } else {
            $groupQuery->where('keterangan_shift', $shift->keterangan_shift);
        }

        $groupShifts = $groupQuery->get();

        if ($groupShifts->isEmpty()) {
            // fallback ke perilaku lama jika entah bagaimana grup tidak ditemukan
            if ($shift->karyawans()->exists()) {
                $message = 'Shift tidak dapat dihapus karena masih digunakan pada data karyawan.';

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message,
                    ], 422);
                }

                return redirect()
                    ->route('manajer.shift-karyawan')
                    ->with('error', $message);
            }

            $id = $shift->id_shift;
            $shift->delete();

            $message = 'Shift karyawan berhasil dihapus.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'data' => [
                        'deleted_ids' => [$id],
                    ],
                ]);
            }

            return redirect()
                ->route('manajer.shift-karyawan')
                ->with('success', $message);
        }

        $hasRelations = $groupShifts->contains(function (ShiftKaryawan $item) {
            return $item->karyawans()->exists();
        });

        if ($hasRelations) {
            $message = 'Shift tidak dapat dihapus karena masih digunakan pada data karyawan.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.shift-karyawan')
                ->with('error', $message);
        }

        $deletedIds = $groupShifts->pluck('id_shift')->all();
        ShiftKaryawan::whereIn('id_shift', $deletedIds)->delete();

        $message = 'Shift karyawan berhasil dihapus.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'deleted_ids' => $deletedIds,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.shift-karyawan')
            ->with('success', $message);
    }

    public function jabatan(): View
    {
        $jabatanList = Jabatan::withCount('karyawan')
            ->orderBy('nama_jabatan')
            ->get();

        return view('manajer.karyawan.jabatan', compact('jabatanList'));
    }

    public function storeJabatan(Request $request)
    {
        $data = $request->validate([
            'nama_jabatan' => ['required', 'string', 'max:100'],
            'gaji_pokok_dasar' => ['nullable', 'numeric', 'min:0'],
            'tunjangan_dasar' => ['nullable', 'numeric', 'min:0'],
            'periode_kenaikan_bulan' => ['nullable', 'integer', 'min:1'],
            'persentase_kenaikan' => ['nullable', 'numeric', 'min:0'],
        ]);

        $normalizedName = mb_strtolower($data['nama_jabatan']);

        $exists = Jabatan::whereRaw('LOWER(nama_jabatan) = ?', [$normalizedName])->exists();

        if ($exists) {
            $message = 'Jabatan sudah ada.';
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.karyawan.jabatan')
                ->withInput()
                ->with('error', $message);
        }

        $user = $request->user();

        $jabatan = new Jabatan();
        $jabatan->id_jabatan = (string) Str::uuid();
        $jabatan->nama_jabatan = $data['nama_jabatan'];
        $jabatan->gaji_pokok_dasar = $data['gaji_pokok_dasar'] ?? 0;
        $jabatan->tunjangan_dasar = $data['tunjangan_dasar'] ?? 0;
        $jabatan->periode_kenaikan_bulan = $data['periode_kenaikan_bulan'] ?? null;
        $jabatan->persentase_kenaikan = $data['persentase_kenaikan'] ?? 0;
        $jabatan->id_manajer_input = $user?->id_user;

        $jabatan->save();
        $totalJabatan = Jabatan::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Jabatan berhasil ditambahkan.',
                'data' => [
                    'id_jabatan' => $jabatan->id_jabatan,
                    'nama_jabatan' => $jabatan->nama_jabatan,
                    'gaji_pokok_dasar' => (float) $jabatan->gaji_pokok_dasar,
                    'tunjangan_dasar' => (float) $jabatan->tunjangan_dasar,
                    'periode_kenaikan_bulan' => $jabatan->periode_kenaikan_bulan,
                    'persentase_kenaikan' => (float) $jabatan->persentase_kenaikan,
                ],
                'meta' => [
                    'total_jabatan' => $totalJabatan,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.karyawan.jabatan')
            ->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function updateJabatan(Request $request, Jabatan $jabatan)
    {
        $data = $request->validate([
            'nama_jabatan' => ['required', 'string', 'max:100'],
            'gaji_pokok_dasar' => ['nullable', 'numeric', 'min:0'],
            'tunjangan_dasar' => ['nullable', 'numeric', 'min:0'],
            'periode_kenaikan_bulan' => ['nullable', 'integer', 'min:1'],
            'persentase_kenaikan' => ['nullable', 'numeric', 'min:0'],
        ]);

        $normalizedName = mb_strtolower($data['nama_jabatan']);

        $exists = Jabatan::whereRaw('LOWER(nama_jabatan) = ?', [$normalizedName])
            ->where('id_jabatan', '!=', $jabatan->id_jabatan)
            ->exists();

        if ($exists) {
            $message = 'Jabatan sudah ada.';
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.karyawan.jabatan')
                ->withInput()
                ->with('error', $message);
        }

        $jabatan->nama_jabatan = $data['nama_jabatan'];
        $jabatan->gaji_pokok_dasar = $data['gaji_pokok_dasar'] ?? 0;
        $jabatan->tunjangan_dasar = $data['tunjangan_dasar'] ?? 0;
        $jabatan->periode_kenaikan_bulan = $data['periode_kenaikan_bulan'] ?? null;
        $jabatan->persentase_kenaikan = $data['persentase_kenaikan'] ?? 0;
        $jabatan->id_manajer_update = $request->user()?->id_user;
        $jabatan->save();
        $totalJabatan = Jabatan::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Jabatan berhasil diperbarui.',
                'data' => [
                    'id_jabatan' => $jabatan->id_jabatan,
                    'nama_jabatan' => $jabatan->nama_jabatan,
                    'gaji_pokok_dasar' => (float) $jabatan->gaji_pokok_dasar,
                    'tunjangan_dasar' => (float) $jabatan->tunjangan_dasar,
                    'periode_kenaikan_bulan' => $jabatan->periode_kenaikan_bulan,
                    'persentase_kenaikan' => (float) $jabatan->persentase_kenaikan,
                ],
                'meta' => [
                    'total_jabatan' => $totalJabatan,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.karyawan.jabatan')
            ->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroyJabatan(Request $request, Jabatan $jabatan)
    {
        if ($jabatan->karyawan()->exists()) {
            $message = 'Jabatan tidak dapat dihapus karena masih digunakan pada data karyawan.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.karyawan.jabatan')
                ->with('error', $message);
        }

        $jabatan->delete();
        $totalJabatan = Jabatan::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Jabatan berhasil dihapus.',
                'data' => [
                    'id_jabatan' => $jabatan->id_jabatan,
                ],
                'meta' => [
                    'total_jabatan' => $totalJabatan,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.karyawan.jabatan')
            ->with('success', 'Jabatan berhasil dihapus.');
    }

    public function absensi(Request $request): View|JsonResponse
    {
        $searchQuery = $request->string('search')->toString();
        $period = $request->input('period');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $today = Carbon::today();

        $hasManualRange = !empty($startDate) || !empty($endDate);

        if (!$hasManualRange && is_string($period) && $period !== '') {
            $now = Carbon::now();

            if ($period === 'today') {
                $startDate = $today->copy()->toDateString();
                $endDate = $today->copy()->toDateString();
            } elseif ($period === 'this_month') {
                $startDate = $now->copy()->startOfMonth()->toDateString();
                $endDate = $now->copy()->endOfMonth()->toDateString();
            } elseif ($period === 'this_year') {
                $startDate = $now->copy()->startOfYear()->toDateString();
                $endDate = $now->copy()->endOfYear()->toDateString();
            }
        }

        $statsQuery = Absensi::query();

        if (!empty($startDate)) {
            $statsQuery->whereDate('tanggal', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $statsQuery->whereDate('tanggal', '<=', $endDate);
        }

        $stats = $statsQuery
            ->selectRaw('COUNT(DISTINCT tanggal) as total_hari')
            ->selectRaw("SUM(CASE WHEN status_hadir = 'hadir' THEN 1 ELSE 0 END) as total_hadir")
            ->selectRaw("SUM(CASE WHEN status_hadir = 'tidak hadir' THEN 1 ELSE 0 END) as total_tidak_hadir")
            ->first();

        $totalKaryawanAktif = Karyawan::where('status_aktif', 1)->count();

        $absensiQuery = Absensi::query();

        if ($searchQuery !== '') {
            $absensiQuery->where(function ($query) use ($searchQuery) {
                $query
                    ->where('tanggal', 'like', "%{$searchQuery}%")
                    ->orWhere('keterangan_absen', 'like', "%{$searchQuery}%");
            });
        }

        if (!empty($startDate)) {
            $absensiQuery->whereDate('tanggal', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $absensiQuery->whereDate('tanggal', '<=', $endDate);
        }

        $absensiList = $absensiQuery
            ->selectRaw('tanggal')
            ->selectRaw("SUM(CASE WHEN status_hadir = 'hadir' THEN 1 ELSE 0 END) as jumlah_hadir")
            ->selectRaw("SUM(CASE WHEN status_hadir = 'tidak hadir' THEN 1 ELSE 0 END) as jumlah_tidak_hadir")
            ->groupBy('tanggal')
            ->orderByDesc('tanggal')
            ->limit(30)
            ->get();

        $currentDate = Carbon::now()->format('d M Y');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'rows' => view('manajer.absensi.partials.table-rows', [
                        'absensiList' => $absensiList,
                        'totalKaryawanAktif' => $totalKaryawanAktif,
                    ])->render(),
                    'stats' => [
                        'total_hari' => (int) ($stats->total_hari ?? 0),
                        'total_hadir' => (int) ($stats->total_hadir ?? 0),
                        'total_tidak_hadir' => (int) ($stats->total_tidak_hadir ?? 0),
                        'total_karyawan_aktif' => (int) $totalKaryawanAktif,
                    ],
                ],
            ]);
        }

        return view('manajer.absensi.index', [
            'stats' => $stats,
            'absensiList' => $absensiList,
            'searchQuery' => $searchQuery,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentDate' => $currentDate,
            'totalKaryawanAktif' => $totalKaryawanAktif,
            'period' => $period,
        ]);
    }

    public function createAbsensi(Request $request): View
    {
        $tanggal = $request->input('tanggal');

        if (empty($tanggal)) {
            $tanggal = Carbon::today()->toDateString();
        }

        $absensiList = collect();
        $total = null;

        return view('manajer.absensi.create', [
            'tanggal' => $tanggal,
            'absensiList' => $absensiList,
            'total' => $total,
        ]);
    }

    public function showAbsensi(string $tanggal): View
    {
        try {
            $parsedDate = Carbon::parse($tanggal)->toDateString();
        } catch (\Throwable $e) {
            $parsedDate = Carbon::today()->toDateString();
        }

        $absensiList = Absensi::with('karyawan')
            ->whereDate('tanggal', $parsedDate)
            ->get()
            ->sortBy(function (Absensi $item) {
                $statusOrder = $item->status_hadir === 'hadir' ? 0 : 1;
                $nama = $item->karyawan?->nama ?? '';

                return $statusOrder . ' ' . $nama;
            })
            ->values();

        $total = Absensi::whereDate('tanggal', $parsedDate)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status_hadir = 'hadir' THEN 1 ELSE 0 END) as hadir")
            ->selectRaw("SUM(CASE WHEN status_hadir = 'tidak hadir' THEN 1 ELSE 0 END) as tidak_hadir")
            ->first();

        return view('manajer.absensi.show', [
            'tanggal' => $parsedDate,
            'absensiList' => $absensiList,
            'total' => $total,
        ]);
    }

    public function editAbsensi(string $tanggal): View
    {
        try {
            $parsedDate = Carbon::parse($tanggal)->toDateString();
        } catch (\Throwable $e) {
            $parsedDate = Carbon::today()->toDateString();
        }

        $absensiList = Absensi::with('karyawan')
            ->whereDate('tanggal', $parsedDate)
            ->get()
            ->sortBy(function (Absensi $item) {
                $statusOrder = $item->status_hadir === 'hadir' ? 0 : 1;
                $nama = $item->karyawan?->nama ?? '';

                return $statusOrder . ' ' . $nama;
            })
            ->values();

        $total = Absensi::whereDate('tanggal', $parsedDate)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status_hadir = 'hadir' THEN 1 ELSE 0 END) as hadir")
            ->selectRaw("SUM(CASE WHEN status_hadir = 'tidak hadir' THEN 1 ELSE 0 END) as tidak_hadir")
            ->first();

        return view('manajer.absensi.edit', [
            'tanggal' => $parsedDate,
            'absensiList' => $absensiList,
            'total' => $total,
        ]);
    }

    public function detailAbsensi(Request $request): View|RedirectResponse
    {
        $tanggal = $request->input('tanggal');

        if (empty($tanggal)) {
            $tanggal = Carbon::today()->toDateString();
        }

        $exists = Absensi::whereDate('tanggal', $tanggal)->exists();

        if ($exists) {
            return redirect()->route('manajer.absensi.show', ['tanggal' => $tanggal]);
        }

        return redirect()->route('manajer.absensi.create', ['tanggal' => $tanggal]);
    }

    public function storeAbsensi(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'tanggal_absensi' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $tanggal = $data['tanggal_absensi'];

        $exists = Absensi::whereDate('tanggal', $tanggal)->exists();

        if ($exists) {
            $message = "Absensi untuk tanggal {$tanggal} sudah ada!";

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return back()->withInput()->with('error', $message);
        }

        $karyawanList = Karyawan::where('status_aktif', 1)
            ->orderBy('nama')
            ->get(['id_karyawan', 'nama']);

        if ($karyawanList->isEmpty()) {
            $message = 'Tidak ada karyawan aktif.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return back()->with('error', $message);
        }

        $karyawanIds = $karyawanList->pluck('id_karyawan')->all();

        $potonganPerHari = PotonganPerhari::whereIn('id_karyawan', $karyawanIds)
            ->pluck('jumlah_perhari', 'id_karyawan');

        $potonganPerMenit = PotonganPermenit::whereIn('id_karyawan', $karyawanIds)
            ->pluck('nominal_permenit', 'id_karyawan');

        $startTime = Carbon::createFromTimeString('08:00:00');

        DB::transaction(function () use ($request, $tanggal, $karyawanList, $potonganPerHari, $potonganPerMenit, $startTime) {
            foreach ($karyawanList as $karyawan) {
                $idKaryawan = $karyawan->id_karyawan;

                $statusHadir = $request->boolean("hadir.{$idKaryawan}") ? 'hadir' : 'tidak hadir';
                $keterangan = $request->input("keterangan.{$idKaryawan}");
                $jamMasuk = $statusHadir === 'hadir'
                    ? $request->input("jam_masuk.{$idKaryawan}")
                    : null;

                $jenisAbsen = 'alpha';

                if ($statusHadir === 'tidak hadir') {
                    $inputJenis = $request->input("jenis_absen.{$idKaryawan}");

                    if (in_array($inputJenis, ['alpha', 'sakit', 'izin', 'cuti'], true)) {
                        $jenisAbsen = $inputJenis;
                    }
                }

                $potPerHari = (float) ($potonganPerHari[$idKaryawan] ?? 0);
                $potPerMenit = (float) ($potonganPerMenit[$idKaryawan] ?? 0);

                $terlambatMenit = 0;
                $potonganTerlambat = 0.0;
                $potonganAbsen = 0.0;

                if ($statusHadir === 'hadir' && $jamMasuk) {
                    $jamMasukCarbon = Carbon::createFromFormat('H:i', $jamMasuk);
                    $diffMinutes = $startTime->diffInMinutes($jamMasukCarbon, false);
                    $terlambatMenit = max(0, $diffMinutes);
                    $potonganTerlambat = $terlambatMenit * $potPerMenit;
                } elseif ($statusHadir === 'tidak hadir' && $jenisAbsen === 'alpha') {
                    $potonganAbsen = $potPerHari;
                }

                $buktiSakit = null;

                if ($request->hasFile("bukti_sakit.{$idKaryawan}")) {
                    $file = $request->file("bukti_sakit.{$idKaryawan}");

                    if ($file->isValid()) {
                        $filename = 'bukti_sakit_' . $idKaryawan . '_' . $tanggal . '.' . $file->getClientOriginalExtension();
                        $file->storeAs('bukti_sakit', $filename, 'public');
                        $buktiSakit = $filename;
                    }
                }

                $absensi = new Absensi();
                $absensi->id_absensi = (string) Str::uuid();
                $absensi->id_karyawan = $idKaryawan;
                $absensi->tanggal = $tanggal;
                $absensi->jam_masuk = $jamMasuk;
                $absensi->status_hadir = $statusHadir;
                $absensi->keterangan_absen = $keterangan;
                $absensi->terlambat_menit = $terlambatMenit;
                $absensi->potongan_terlambat = $potonganTerlambat;
                $absensi->potongan_absen = $potonganAbsen;
                $absensi->jenis_absen = $jenisAbsen;
                $absensi->bukti_sakit = $buktiSakit;
                $absensi->save();
            }
        });

        $message = "Absensi berhasil dicatat untuk tanggal {$tanggal}!";

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return redirect()
            ->route('manajer.absensi')
            ->with('success', $message);
    }

    public function updateAbsensi(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'tanggal_absensi' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $tanggal = $data['tanggal_absensi'];

        $karyawanList = Karyawan::where('status_aktif', 1)
            ->orderBy('nama')
            ->get(['id_karyawan', 'nama']);

        if ($karyawanList->isEmpty()) {
            $message = 'Tidak ada karyawan aktif.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return back()->with('error', $message);
        }

        $karyawanIds = $karyawanList->pluck('id_karyawan')->all();

        $potonganPerHari = PotonganPerhari::whereIn('id_karyawan', $karyawanIds)
            ->pluck('jumlah_perhari', 'id_karyawan');

        $potonganPerMenit = PotonganPermenit::whereIn('id_karyawan', $karyawanIds)
            ->pluck('nominal_permenit', 'id_karyawan');

        $startTime = Carbon::createFromTimeString('08:00:00');

        DB::transaction(function () use ($request, $tanggal, $karyawanList, $potonganPerHari, $potonganPerMenit, $startTime) {
            $existingAbsensiByKaryawan = Absensi::whereDate('tanggal', $tanggal)
                ->get()
                ->keyBy('id_karyawan');

            Absensi::whereDate('tanggal', $tanggal)->delete();

            foreach ($karyawanList as $karyawan) {
                $idKaryawan = $karyawan->id_karyawan;
                $existing = $existingAbsensiByKaryawan->get($idKaryawan);

                $statusHadir = $request->boolean("hadir.{$idKaryawan}") ? 'hadir' : 'tidak hadir';
                $keterangan = $request->input("keterangan.{$idKaryawan}");
                $jamMasuk = $statusHadir === 'hadir'
                    ? $request->input("jam_masuk.{$idKaryawan}")
                    : null;

                $jenisAbsen = 'alpha';

                if ($statusHadir === 'tidak hadir' && $keterangan) {
                    $lower = mb_strtolower($keterangan);

                    if (str_contains($lower, 'sakit')) {
                        $jenisAbsen = 'sakit';
                    } elseif (str_contains($lower, 'izin')) {
                        $jenisAbsen = 'izin';
                    } elseif (str_contains($lower, 'cuti')) {
                        $jenisAbsen = 'cuti';
                    }
                }

                $potPerHari = (float) ($potonganPerHari[$idKaryawan] ?? 0);
                $potPerMenit = (float) ($potonganPerMenit[$idKaryawan] ?? 0);

                $terlambatMenit = 0;
                $potonganTerlambat = 0.0;
                $potonganAbsen = 0.0;

                if ($statusHadir === 'hadir' && $jamMasuk) {
                    $jamMasukCarbon = Carbon::createFromFormat('H:i', $jamMasuk);
                    $diffMinutes = $startTime->diffInMinutes($jamMasukCarbon, false);
                    $terlambatMenit = max(0, $diffMinutes);
                    $potonganTerlambat = $terlambatMenit * $potPerMenit;
                } elseif ($statusHadir === 'tidak hadir' && $jenisAbsen === 'alpha') {
                    $potonganAbsen = $potPerHari;
                }

                $buktiSakit = $existing?->bukti_sakit;

                if ($request->hasFile("bukti_sakit.{$idKaryawan}")) {
                    $file = $request->file("bukti_sakit.{$idKaryawan}");

                    if ($file->isValid()) {
                        $filename = 'bukti_sakit_' . $idKaryawan . '_' . $tanggal . '.' . $file->getClientOriginalExtension();
                        $file->storeAs('bukti_sakit', $filename, 'public');
                        $buktiSakit = $filename;
                    }
                }

                $absensi = new Absensi();
                $absensi->id_absensi = (string) Str::uuid();
                $absensi->id_karyawan = $idKaryawan;
                $absensi->tanggal = $tanggal;
                $absensi->jam_masuk = $jamMasuk;
                $absensi->status_hadir = $statusHadir;
                $absensi->keterangan_absen = $keterangan;
                $absensi->terlambat_menit = $terlambatMenit;
                $absensi->potongan_terlambat = $potonganTerlambat;
                $absensi->potongan_absen = $potonganAbsen;
                $absensi->jenis_absen = $jenisAbsen;
                $absensi->bukti_sakit = $buktiSakit;
                $absensi->save();
            }
        });

        $message = "Absensi berhasil diperbarui untuk tanggal {$tanggal}!";

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return redirect()
            ->route('manajer.absensi')
            ->with('success', $message);
    }

    public function destroyAbsensi(Request $request, string $tanggal): RedirectResponse|JsonResponse
    {
        try {
            $parsedDate = Carbon::parse($tanggal)->toDateString();
        } catch (\Throwable $e) {
            $message = 'Format tanggal tidak valid.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.absensi')
                ->with('error', $message);
        }

        $exists = Absensi::whereDate('tanggal', $parsedDate)->exists();

        if (! $exists) {
            $message = "Tidak ada data absensi untuk tanggal {$parsedDate}.";

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 404);
            }

            return redirect()
                ->route('manajer.absensi')
                ->with('error', $message);
        }

        Absensi::whereDate('tanggal', $parsedDate)->delete();

        $message = "Absensi untuk tanggal {$parsedDate} berhasil dihapus.";

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return redirect()
            ->route('manajer.absensi')
            ->with('success', $message);
    }

    public function getKaryawanAktif(): JsonResponse
    {
        $karyawanList = Karyawan::where('status_aktif', 1)
            ->orderBy('nama')
            ->get(['id_karyawan', 'nama']);

        return response()->json([
            'status' => 'success',
            'data' => $karyawanList,
        ]);
    }

    public function getAbsensiByTanggal(Request $request): JsonResponse
    {
        $tanggal = $request->input('tanggal');

        if (empty($tanggal)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Parameter tanggal wajib diisi.',
            ], 422);
        }

        $absensiList = Absensi::query()
            ->join('karyawan', 'karyawan.id_karyawan', '=', 'absensi.id_karyawan')
            ->whereDate('absensi.tanggal', $tanggal)
            ->orderBy('karyawan.nama')
            ->get([
                'absensi.id_absensi',
                'absensi.id_karyawan',
                'karyawan.nama',
                'absensi.status_hadir',
                'absensi.jam_masuk',
                'absensi.keterangan_absen',
                'absensi.jenis_absen',
                'absensi.bukti_sakit',
            ]);

        return response()->json([
            'status' => 'success',
            'data' => $absensiList,
        ]);
    }

    public function bahanBaku(Request $request): View
    {
        $search = $request->string('search')->toString();
        $satuanFilter = $request->input('satuan');

        $query = BahanBaku::query()->orderBy('nama_bahan');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_bahan', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        if (!empty($satuanFilter)) {
            $query->where('satuan', $satuanFilter);
        }

        $bahanList = $query->paginate(20)->withQueryString();

        $totalBahan = BahanBaku::count();
        $totalStok = (float) (BahanBaku::sum('stok') ?? 0);
        $totalStokSisaKemarin = (float) (BahanBaku::sum('stok_sisa_kemarin') ?? 0);

        $satuanOptions = BahanBaku::query()
            ->select('satuan')
            ->distinct()
            ->orderBy('satuan')
            ->pluck('satuan')
            ->all();

        return view('manajer.bahan-baku.index', compact(
            'bahanList',
            'search',
            'satuanFilter',
            'totalBahan',
            'totalStok',
            'totalStokSisaKemarin',
            'satuanOptions',
        ));
    }

    public function createBahanBaku(): View
    {
        return view('manajer.bahan-baku.create');
    }

    public function storeBahanBaku(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:20'],
            'stok' => ['nullable', 'numeric', 'min:0'],
            'stok_sisa_kemarin' => ['nullable', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $user = $request->user();

        $bahan = new BahanBaku();
        $bahan->id_bahan = (string) Str::uuid();
        $bahan->nama_bahan = $data['nama_bahan'];
        $bahan->satuan = $data['satuan'];
        $bahan->stok = $data['stok'] ?? 0;
        $bahan->stok_sisa_kemarin = $data['stok_sisa_kemarin'] ?? 0;
        $bahan->keterangan = $data['keterangan'] ?? null;
        $bahan->id_manajer_input = $user?->id_user;
        $bahan->save();

        return redirect()
            ->route('manajer.bahan-baku')
            ->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function showBahanBaku(BahanBaku $bahan): View
    {
        $bahan->load(['manajerInput', 'manajerUpdate']);

        return view('manajer.bahan-baku.show', compact('bahan'));
    }

    public function editBahanBaku(BahanBaku $bahan): View
    {
        return view('manajer.bahan-baku.edit', compact('bahan'));
    }

    public function updateBahanBaku(Request $request, BahanBaku $bahan): RedirectResponse
    {
        $data = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:20'],
            'stok' => ['nullable', 'numeric', 'min:0'],
            'stok_sisa_kemarin' => ['nullable', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $user = $request->user();

        $bahan->nama_bahan = $data['nama_bahan'];
        $bahan->satuan = $data['satuan'];
        $bahan->stok = $data['stok'] ?? 0;
        $bahan->stok_sisa_kemarin = $data['stok_sisa_kemarin'] ?? 0;
        $bahan->keterangan = $data['keterangan'] ?? null;
        $bahan->id_manajer_update = $user?->id_user;
        $bahan->save();

        return redirect()
            ->route('manajer.bahan-baku')
            ->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroyBahanBaku(Request $request, BahanBaku $bahan)
    {
        $id = $bahan->id_bahan;
        $nama = $bahan->nama_bahan ?? $id;

        $bahan->delete();

        $totalBahan = BahanBaku::count();
        $totalStok = (float) (BahanBaku::sum('stok') ?? 0);
        $totalStokSisaKemarin = (float) (BahanBaku::sum('stok_sisa_kemarin') ?? 0);

        $message = __("Bahan baku :name berhasil dihapus.", ['name' => $nama]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_bahan' => $id,
                ],
                'meta' => [
                    'total_bahan' => $totalBahan,
                    'total_stok' => $totalStok,
                    'total_stok_sisa_kemarin' => $totalStokSisaKemarin,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.bahan-baku')
            ->with('success', $message);
    }

    public function pembelianBahan(): View
    {
        return view('manajer.bahan-baku.pembelian');
    }

    public function pemakaianBahan(): View
    {
        return view('manajer.bahan-baku.pemakaian');
    }

    public function createMenu(Request $request): View
    {
        $categories = KategoriMenu::orderBy('nama_kategori')->get();

        return view('manajer.menu.create', compact('categories'));
    }

    public function storeMenu(Request $request)
    {
        $data = $request->validate([
            'nama_menu' => ['required', 'string', 'max:100'],
            'id_kategori' => ['required', 'string', 'exists:kategori_menu,id_kategori'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['nullable', 'integer', 'min:0'],
            'foto_menu' => ['nullable', 'image', 'max:5120'],
        ]);

        $user = $request->user();

        $menu = new Menu();
        $menu->id_menu = (string) Str::uuid();
        $menu->nama_menu = $data['nama_menu'];
        $menu->id_kategori = $data['id_kategori'];
        $menu->harga = $data['harga'];
        $menu->stok = $data['stok'] ?? 0;
        $menu->id_manajer_input = $user?->id_user;
        $menu->is_deleted = 0;

        if ($request->hasFile('foto_menu')) {
            $file = $request->file('foto_menu');
            $filename = 'menu_' . now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('menu', $filename, 'public');
            $menu->foto_menu = $filename;
        }

        $menu->save();

        $message = 'Menu berhasil ditambahkan.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_menu' => $menu->id_menu,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.menu')
            ->with('success', $message);
    }

    public function showMenu(Menu $menu): View
    {
        $menu->load(['kategori', 'manajerInput', 'manajerUpdate']);

        return view('manajer.menu.show', compact('menu'));
    }

    public function editMenu(Menu $menu): View
    {
        $categories = KategoriMenu::orderBy('nama_kategori')->get();

        return view('manajer.menu.edit', compact('menu', 'categories'));
    }

    public function updateMenu(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'nama_menu' => ['required', 'string', 'max:100'],
            'id_kategori' => ['required', 'string', 'exists:kategori_menu,id_kategori'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['nullable', 'integer', 'min:0'],
            'foto_menu' => ['nullable', 'image', 'max:5120'],
        ]);

        $user = $request->user();

        $menu->nama_menu = $data['nama_menu'];
        $menu->id_kategori = $data['id_kategori'];
        $menu->harga = $data['harga'];
        $menu->stok = $data['stok'] ?? 0;
        $menu->id_manajer_update = $user?->id_user;

        if ($request->hasFile('foto_menu')) {
            if ($menu->foto_menu && Storage::disk('public')->exists('menu/' . $menu->foto_menu)) {
                Storage::disk('public')->delete('menu/' . $menu->foto_menu);
            }

            $file = $request->file('foto_menu');
            $filename = 'menu_' . now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('menu', $filename, 'public');
            $menu->foto_menu = $filename;
        }

        $menu->save();

        $message = 'Menu berhasil diperbarui.';

        if ($request->expectsJson()) {
            $menu->load(['kategori']);

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_menu' => $menu->id_menu,
                    'nama_menu' => $menu->nama_menu,
                    'kategori_id' => $menu->id_kategori,
                    'kategori_nama' => optional($menu->kategori)->nama_kategori,
                    'harga' => (float) $menu->harga,
                    'harga_display' => 'Rp ' . number_format($menu->harga, 0, ',', '.'),
                    'stok' => (int) $menu->stok,
                    'foto_menu_url' => $menu->foto_menu_url,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.menu')
            ->with('success', $message);
    }

    public function destroyMenu(Request $request, Menu $menu)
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

    public function menu(Request $request): View|JsonResponse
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
                    'pagination' => (string) $menuList->links(),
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
