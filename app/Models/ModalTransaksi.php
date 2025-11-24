<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModalTransaksi extends Model
{
    protected $table = 'modal_transaksi';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'tanggal',
        'tipe',
        'arah',
        'jumlah',
        'keterangan',
        'foto_bukti',
        'id_pengeluaran',
        'id_pembelian',
        'id_gaji_bulanan',
        'id_pembagian_laba',
        'id_manajer_input',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'jumlah' => 'float',
    ];
}
