<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StokLog extends Model
{
    use HasFactory;

    protected $table = 'stok_log';

    protected $primaryKey = 'id_stok_log';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = true;

    protected $fillable = [
        'id_stok_log',
        'id_bahan',
        'tipe_transaksi',
        'jumlah_perubahan',
        'stok_sebelum',
        'stok_sesudah',
        'tanggal_transaksi',
        'referensi_id',
        'referensi_tipe',
        'keterangan',
        'id_user_input',
    ];

    protected $casts = [
        'jumlah_perubahan' => 'decimal:2',
        'stok_sebelum' => 'decimal:2',
        'stok_sesudah' => 'decimal:2',
        'tanggal_transaksi' => 'datetime',
    ];

    /**
     * Get the bahan that owns the StokLog
     */
    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan');
    }

    /**
     * Get the user who input the StokLog
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user_input', 'id_user');
    }

    /**
     * Scope untuk transaksi penggunaan (pengurangan stok)
     */
    public function scopePenggunaan($query)
    {
        return $query->where('tipe_transaksi', 'penggunaan');
    }

    /**
     * Scope untuk transaksi penambahan stok
     */
    public function scopePenambahan($query)
    {
        return $query->where('jumlah_perubahan', '>', 0);
    }

    /**
     * Scope untuk transaksi pengurangan stok
     */
    public function scopePengurangan($query)
    {
        return $query->where('jumlah_perubahan', '<', 0);
    }

    /**
     * Scope untuk tanggal tertentu
     */
    public function scopeTanggal($query, $tanggal)
    {
        return $query->whereDate('tanggal_transaksi', $tanggal);
    }

    /**
     * Scope untuk range tanggal
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal_transaksi', [$startDate, $endDate]);
    }

    /**
     * Get formatted jumlah perubahan with sign
     */
    public function getFormattedJumlahPerubahanAttribute(): string
    {
        $jumlah = $this->jumlah_perubahan;
        return $jumlah >= 0 ? '+' . number_format($jumlah, 2) : number_format($jumlah, 2);
    }

    /**
     * Get color class for perubahan
     */
    public function getPerubahanColorAttribute(): string
    {
        if ($this->jumlah_perubahan > 0) {
            return 'text-success';
        } elseif ($this->jumlah_perubahan < 0) {
            return 'text-danger';
        }
        return 'text-muted';
    }

    /**
     * Get icon for transaksi type
     */
    public function getTransaksiIconAttribute(): string
    {
        return match($this->tipe_transaksi) {
            'penggunaan' => 'fas fa-minus-circle',
            'penambahan' => 'fas fa-plus-circle',
            'adjustment' => 'fas fa-sync-alt',
            default => 'fas fa-exchange-alt'
        };
    }

    /**
     * Get label for transaksi type
     */
    public function getTransaksiLabelAttribute(): string
    {
        return match($this->tipe_transaksi) {
            'penggunaan' => 'Pemakaian',
            'penambahan' => 'Penambahan',
            'adjustment' => 'Penyesuaian',
            default => 'Transaksi'
        };
    }
}
