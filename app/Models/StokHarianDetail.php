<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StokHarianDetail extends Model
{
    use HasFactory;

    protected $table = 'stok_harian_detail';

    protected $primaryKey = 'id_detail';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = true;

    protected $fillable = [
        'id_detail',
        'id_stok_harian',
        'id_bahan',
        'stok_akhir',
        'catatan',
    ];

    protected $casts = [
        'stok_akhir' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function stokHarian(): BelongsTo
    {
        return $this->belongsTo(StokHarian::class, 'id_stok_harian', 'id_stok_harian');
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan');
    }
}
