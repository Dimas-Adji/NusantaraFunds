<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $primaryKey = 'id_transaksi';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id_transaksi',
        'tanggal',
        'id_kasir',
        'total_sebelum_diskon',
        'diskon_total',
        'total_bayar',
        'metode_pembayaran',
        'status_pembayaran',
        'id_pelanggan',
        'is_deleted',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'total_sebelum_diskon' => 'decimal:2',
        'diskon_total' => 'decimal:2',
        'total_bayar' => 'decimal:2',
        'is_deleted' => 'boolean',
    ];

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_kasir', 'id_user');
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function details(): HasMany
    {
        return $this->hasMany(TransaksiDetail::class, 'id_transaksi', 'id_transaksi');
    }

    public function getRouteKeyName(): string
    {
        return 'id_transaksi';
    }
}
