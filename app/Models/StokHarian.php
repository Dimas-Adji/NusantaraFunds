<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StokHarian extends Model
{
    use HasFactory;

    protected $table = 'stok_harian';

    protected $primaryKey = 'id_stok_harian';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = true;

    protected $fillable = [
        'id_stok_harian',
        'tanggal',
        'keterangan',
        'id_manajer_input',
        'id_manajer_update',
    ];

    protected $casts = [
        'tanggal' => 'date',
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

    public function details(): HasMany
    {
        return $this->hasMany(StokHarianDetail::class, 'id_stok_harian', 'id_stok_harian');
    }
}
