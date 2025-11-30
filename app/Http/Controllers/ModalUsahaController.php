<?php

namespace App\Http\Controllers;

use App\Models\ModalUsaha;
use App\Models\PengeluaranModal;
use App\Models\PembelianBahanModal;
use App\Models\BahanBaku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class ModalUsahaController extends Controller
{
    /**
     * Display modal dashboard
     */
    public function index()
    {
        $modal = ModalUsaha::with(['pengeluaran' => function($query) {
            $query->orderBy('tanggal_pengeluaran', 'desc')->take(10);
        }, 'pembelianBahan' => function($query) {
            $query->orderBy('tanggal_pembelian', 'desc')->take(10);
        }, 'manajerInput', 'manajerUpdate'])->firstOrCreate([
            'id' => 1
        ], [
            'jumlah_modal' => 5000000.00,
            'modal_terpakai' => 0.00,
            'keterangan' => 'Modal usaha awal',
            'status' => 'active',
            'id_manajer_input' => auth()->id()
        ]);

        $stats = [
            'total_modal' => $modal->jumlah_modal,
            'modal_terpakai' => $modal->modal_terpakai,
            'sisa_modal' => $modal->sisa_modal,
            'total_pengeluaran_3bulan' => $modal->getTotalPengeluaran3Bulan(),
            'total_pembelian_3bulan' => $modal->getTotalPembelian3Bulan(),
            'sisa_limit_pengeluaran' => $modal->getSisaLimitPengeluaran(),
            'sisa_limit_pembelian' => $modal->getSisaLimitPembelian()
        ];

        return Inertia::render('ModalUsaha/Index', [
            'modal' => $modal,
            'stats' => $stats,
            'recentPengeluaran' => $modal->pengeluaran,
            'recentPembelian' => $modal->pembelianBahan
        ]);
    }

    /**
     * Store new modal usaha
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'jumlah_modal' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        ModalUsaha::updateOrCreate(
            ['id' => 1],
            [
                'jumlah_modal' => $request->jumlah_modal,
                'keterangan' => $request->keterangan,
                'status' => 'active',
                'id_manajer_update' => auth()->id()
            ]
        );

        return redirect()->route('modal-usaha.index')
            ->with('success', 'Modal usaha berhasil diperbarui');
    }

    /**
     * Add pengeluaran
     */
    public function addPengeluaran(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'jumlah' => 'required|numeric|min:0.01',
            'keterangan' => 'required|string|max:255',
            'tipe' => 'required|in:operasional,darurat,investasi',
            'tanggal_pengeluaran' => 'required|date'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $modal = ModalUsaha::findOrFail(1);

        try {
            $pengeluaran = $modal->addPengeluaran(
                $request->jumlah,
                $request->keterangan,
                $request->tipe,
                $request->tanggal_pengeluaran
            );

            return redirect()->route('modal-usaha.index')
                ->with('success', 'Pengeluaran berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Add pembelian bahan
     */
    public function addPembelianBahan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_bahan' => 'required|exists:bahan_baku,id_bahan',
            'jumlah' => 'required|numeric|min:0.01',
            'harga_satuan' => 'required|numeric|min:0.01',
            'supplier' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:255',
            'tanggal_pembelian' => 'required|date'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $modal = ModalUsaha::findOrFail(1);

        try {
            $pembelian = $modal->addPembelianBahan(
                $request->id_bahan,
                $request->jumlah,
                $request->harga_satuan,
                $request->supplier,
                $request->keterangan,
                $request->tanggal_pembelian
            );

            return redirect()->route('modal-usaha.index')
                ->with('success', 'Pembelian bahan berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Get pengeluaran history
     */
    public function pengeluaranHistory(Request $request)
    {
        $modal = ModalUsaha::findOrFail(1);
        
        $pengeluaran = $modal->pengeluaran()
            ->with(['manajerInput'])
            ->when($request->start_date, function($query) use ($request) {
                $query->whereDate('tanggal_pengeluaran', '>=', $request->start_date);
            })
            ->when($request->end_date, function($query) use ($request) {
                $query->whereDate('tanggal_pengeluaran', '<=', $request->end_date);
            })
            ->when($request->tipe, function($query) use ($request) {
                $query->where('tipe', $request->tipe);
            })
            ->orderBy('tanggal_pengeluaran', 'desc')
            ->paginate(20);

        return Inertia::render('ModalUsaha/PengeluaranHistory', [
            'pengeluaran' => $pengeluaran,
            'filters' => $request->only(['start_date', 'end_date', 'tipe'])
        ]);
    }

    /**
     * Get pembelian history
     */
    public function pembelianHistory(Request $request)
    {
        $modal = ModalUsaha::findOrFail(1);
        
        $pembelian = $modal->pembelianBahan()
            ->with(['bahanBaku', 'manajerInput'])
            ->when($request->start_date, function($query) use ($request) {
                $query->whereDate('tanggal_pembelian', '>=', $request->start_date);
            })
            ->when($request->end_date, function($query) use ($request) {
                $query->whereDate('tanggal_pembelian', '<=', $request->end_date);
            })
            ->when($request->supplier, function($query) use ($request) {
                $query->where('supplier', 'like', '%' . $request->supplier . '%');
            })
            ->orderBy('tanggal_pembelian', 'desc')
            ->paginate(20);

        return Inertia::render('ModalUsaha/PembelianHistory', [
            'pembelian' => $pembelian,
            'filters' => $request->only(['start_date', 'end_date', 'supplier'])
        ]);
    }

    /**
     * Get modal statistics
     */
    public function statistics()
    {
        $modal = ModalUsaha::findOrFail(1);
        
        $stats = [
            'total_modal' => $modal->jumlah_modal,
            'modal_terpakai' => $modal->modal_terpakai,
            'sisa_modal' => $modal->sisa_modal,
            'persentase_terpakai' => ($modal->modal_terpakai / $modal->jumlah_modal) * 100,
            'total_pengeluaran_3bulan' => $modal->getTotalPengeluaran3Bulan(),
            'total_pembelian_3bulan' => $modal->getTotalPembelian3Bulan(),
            'sisa_limit_pengeluaran' => $modal->getSisaLimitPengeluaran(),
            'sisa_limit_pembelian' => $modal->getSisaLimitPembelian(),
            'persentase_pengeluaran' => ($modal->getTotalPengeluaran3Bulan() / 60) * 100,
            'persentase_pembelian' => ($modal->getTotalPembelian3Bulan() / 60) * 100
        ];

        return response()->json($stats);
    }
}
