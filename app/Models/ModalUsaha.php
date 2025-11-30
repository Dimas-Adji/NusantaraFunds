<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class ModalUsaha extends Model
{
    use HasFactory;

    protected $table = 'modal_usaha';
    
    protected $fillable = [
        'jumlah_modal',
        'modal_terpakai',
        'keterangan',
        'status',
        'id_manajer_input',
        'id_manajer_update'
    ];

    protected $casts = [
        'jumlah_modal' => 'decimal:2',
        'modal_terpakai' => 'decimal:2',
        'sisa_modal' => 'decimal:2'
    ];

    /**
     * Get all pengeluaran for this modal
     */
    public function pengeluaran(): HasMany
    {
        return $this->hasMany(PengeluaranModal::class, 'id_modal_usaha');
    }

    /**
     * Get all pembelian bahan for this modal
     */
    public function pembelianBahan(): HasMany
    {
        return $this->hasMany(PembelianBahanModal::class, 'id_modal_usaha');
    }

    /**
     * Get manager who input this modal
     */
    public function manajerInput()
    {
        return $this->belongsTo(User::class, 'id_manajer_input', 'id_user');
    }

    /**
     * Get manager who last update this modal
     */
    public function manajerUpdate()
    {
        return $this->belongsTo(User::class, 'id_manajer_update', 'id_user');
    }

    /**
     * Add pengeluaran and automatically reduce modal
     */
    public function addPengeluaran($jumlah, $keterangan, $tipe = 'operasional', $tanggal = null)
    {
        // Check if adding this pengeluaran exceeds 60 per 3 months limit
        if (!$this->checkPengeluaranLimit($jumlah, $tanggal)) {
            throw new \Exception('Pengeluaran melebihi batas 60 per 3 bulan');
        }

        // Check if there's enough modal
        if ($this->sisa_modal < $jumlah) {
            throw new \Exception('Sisa modal tidak mencukupi');
        }

        return DB::transaction(function () use ($jumlah, $keterangan, $tipe, $tanggal) {
            // Create pengeluaran record
            $pengeluaran = $this->pengeluaran()->create([
                'jumlah' => $jumlah,
                'keterangan' => $keterangan,
                'tipe' => $tipe,
                'tanggal_pengeluaran' => $tanggal ?: now()->toDateString(),
                'id_manajer_input' => auth()->id()
            ]);

            // Update modal terpakai
            $this->increment('modal_terpakai', $jumlah);
            $this->touch();

            return $pengeluaran;
        });
    }

    /**
     * Add pembelian bahan and automatically reduce modal
     */
    public function addPembelianBahan($id_bahan, $jumlah, $harga_satuan, $supplier = null, $keterangan = null, $tanggal = null)
    {
        $total_harga = $jumlah * $harga_satuan;

        // Check if adding this pembelian exceeds 60 per 3 months limit
        if (!$this->checkPembelianLimit($total_harga, $tanggal)) {
            throw new \Exception('Pembelian bahan melebihi batas 60 per 3 bulan');
        }

        // Check if there's enough modal
        if ($this->sisa_modal < $total_harga) {
            throw new \Exception('Sisa modal tidak mencukupi');
        }

        return DB::transaction(function () use ($id_bahan, $jumlah, $harga_satuan, $total_harga, $supplier, $keterangan, $tanggal) {
            // Create pembelian record
            $pembelian = $this->pembelianBahan()->create([
                'id_bahan' => $id_bahan,
                'jumlah' => $jumlah,
                'harga_satuan' => $harga_satuan,
                'total_harga' => $total_harga,
                'supplier' => $supplier,
                'keterangan' => $keterangan,
                'tanggal_pembelian' => $tanggal ?: now()->toDateString(),
                'id_manajer_input' => auth()->id()
            ]);

            // Update bahan baku stok and modal
            $bahan = BahanBaku::find($id_bahan);
            if ($bahan) {
                $bahan->increment('stok', $jumlah);
                $bahan->increment('modal_bahan', $total_harga);
                $bahan->update([
                    'harga_modal_satuan' => $bahan->modal_bahan / $bahan->stok,
                    'id_manajer_update' => auth()->id()
                ]);
            }

            // Update modal terpakai
            $this->increment('modal_terpakai', $total_harga);
            $this->touch();

            return $pembelian;
        });
    }

    /**
     * Check if pengeluaran exceeds 60 per 3 months limit
     */
    private function checkPengeluaranLimit($jumlah_baru, $tanggal = null)
    {
        $tanggal = $tanggal ? date('Y-m-d', strtotime($tanggal)) : now()->toDateString();
        $tanggal_awal = date('Y-m-d', strtotime('-3 months', strtotime($tanggal)));

        $total_pengeluaran = $this->pengeluaran()
            ->whereBetween('tanggal_pengeluaran', [$tanggal_awal, $tanggal])
            ->sum('jumlah');

        return ($total_pengeluaran + $jumlah_baru) <= 60;
    }

    /**
     * Check if pembelian exceeds 60 per 3 months limit
     */
    private function checkPembelianLimit($jumlah_baru, $tanggal = null)
    {
        $tanggal = $tanggal ? date('Y-m-d', strtotime($tanggal)) : now()->toDateString();
        $tanggal_awal = date('Y-m-d', strtotime('-3 months', strtotime($tanggal)));

        $total_pembelian = $this->pembelianBahan()
            ->whereBetween('tanggal_pembelian', [$tanggal_awal, $tanggal])
            ->sum('total_harga');

        return ($total_pembelian + $jumlah_baru) <= 60;
    }

    /**
     * Get total pengeluaran in last 3 months
     */
    public function getTotalPengeluaran3Bulan()
    {
        $tanggal_awal = date('Y-m-d', strtotime('-3 months'));
        
        return $this->pengeluaran()
            ->where('tanggal_pengeluaran', '>=', $tanggal_awal)
            ->sum('jumlah');
    }

    /**
     * Get total pembelian bahan in last 3 months
     */
    public function getTotalPembelian3Bulan()
    {
        $tanggal_awal = date('Y-m-d', strtotime('-3 months'));
        
        return $this->pembelianBahan()
            ->where('tanggal_pembelian', '>=', $tanggal_awal)
            ->sum('total_harga');
    }

    /**
     * Get remaining pengeluaran limit for 3 months
     */
    public function getSisaLimitPengeluaran()
    {
        return 60 - $this->getTotalPengeluaran3Bulan();
    }

    /**
     * Get remaining pembelian limit for 3 months
     */
    public function getSisaLimitPembelian()
    {
        return 60 - $this->getTotalPembelian3Bulan();
    }
}
