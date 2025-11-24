<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BahanBaku extends Model
{
    use HasFactory;

    protected $table = 'bahan_baku';

    protected $primaryKey = 'id_bahan';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = true;

    protected $fillable = [
        'id_bahan',
        'nama_bahan',
        'satuan',
        'stok',
        'keterangan',
        'id_manajer_input',
        'id_manajer_update',
    ];

    protected $casts = [
        'stok' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function manajerInput(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_manajer_input', 'id_user');
    }

    public function manajerUpdate(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_manajer_update', 'id_user');
    }

    public function pembelianBahan(): HasMany
    {
        return $this->hasMany(PembelianBahan::class, 'id_bahan', 'id_bahan');
    }

    public function penggunaanBahan(): HasMany
    {
        return $this->hasMany(PenggunaanBahan::class, 'id_bahan', 'id_bahan');
    }

    public function getRouteKeyName(): string
    {
        return 'id_bahan';
    }
}
