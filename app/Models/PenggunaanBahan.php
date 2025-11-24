<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenggunaanBahan extends Model
{
    use HasFactory;

    protected $table = 'penggunaan_bahan';

    protected $primaryKey = 'id_penggunaan';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = true;

    protected $fillable = [
        'id_penggunaan',
        'id_transaksi_pemakaian',
        'id_bahan',
        'tanggal',
        'jumlah_digunakan',
        'keterangan',
        'tanggal_terjadi',
        'id_manajer_input',
        'id_manajer_update',
    ];

    protected $casts = [
        'jumlah_digunakan' => 'decimal:2',
        'tanggal' => 'datetime',
        'tanggal_terjadi' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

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
