<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembelianBahan extends Model
{
    use HasFactory;

    protected $table = 'pembelian_bahan';

    protected $primaryKey = 'id_pembelian';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = true;

    protected $fillable = [
        'id_pembelian',
        'id_transaksi_pembelian',
        'id_bahan',
        'tanggal_pembelian',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'keterangan',
        'foto_bahan',
        'foto_bukti',
        'tanggal_terjadi',
        'id_manajer_input',
        'id_manajer_update',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'harga_satuan' => 'decimal:2',
        'total_harga' => 'decimal:2',
        'total_harga_transaksi' => 'decimal:2',
        'tanggal_pembelian' => 'datetime',
        'tanggal_terjadi' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Accessor untuk manajerInput pada query yang dikelompokkan
    public function getManajerInputAttribute()
    {
        // Jika relasi sudah di-load, gunakan itu
        if (isset($this->relations['manajerInput'])) {
            return $this->relations['manajerInput'];
        }
        
        // Fallback ke relasi biasa
        return $this->belongsTo(User::class, 'id_manajer_input', 'id_user');
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan');
    }

    public function manajerInput(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_manajer_input', 'id_user');
    }

    public function manajerUpdate(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_manajer_update', 'id_user');
    }
}
