<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengeluaranModal extends Model
{
    use HasFactory;

    protected $table = 'pengeluaran_modal';
    
    protected $fillable = [
        'id_modal_usaha',
        'jumlah',
        'keterangan',
        'tanggal_pengeluaran',
        'tipe',
        'id_manajer_input',
        'id_manajer_update'
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'tanggal_pengeluaran' => 'date'
    ];

    /**
     * Get the modal usaha that owns the pengeluaran
     */
    public function modalUsaha(): BelongsTo
    {
        return $this->belongsTo(ModalUsaha::class, 'id_modal_usaha');
    }

    /**
     * Get manager who input this pengeluaran
     */
    public function manajerInput()
    {
        return $this->belongsTo(User::class, 'id_manajer_input', 'id_user');
    }

    /**
     * Get manager who last update this pengeluaran
     */
    public function manajerUpdate()
    {
        return $this->belongsTo(User::class, 'id_manajer_update', 'id_user');
    }
}
