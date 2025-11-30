<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembelianBahanModal extends Model
{
    use HasFactory;

    protected $table = 'pembelian_bahan_modal';
    
    protected $fillable = [
        'id_modal_usaha',
        'id_bahan',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'tanggal_pembelian',
        'supplier',
        'keterangan',
        'id_manajer_input',
        'id_manajer_update'
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'harga_satuan' => 'decimal:2',
        'total_harga' => 'decimal:2',
        'tanggal_pembelian' => 'date'
    ];

    /**
     * Get the modal usaha that owns the pembelian
     */
    public function modalUsaha(): BelongsTo
    {
        return $this->belongsTo(ModalUsaha::class, 'id_modal_usaha');
    }

    /**
     * Get the bahan baku for this pembelian
     */
    public function bahanBaku(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan');
    }

    /**
     * Get manager who input this pembelian
     */
    public function manajerInput()
    {
        return $this->belongsTo(User::class, 'id_manajer_input', 'id_user');
    }

    /**
     * Get manager who last update this pembelian
     */
    public function manajerUpdate()
    {
        return $this->belongsTo(User::class, 'id_manajer_update', 'id_user');
    }
}
