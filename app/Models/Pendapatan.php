<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Pendapatan extends Model
{
    use HasFactory;

    protected $table = 'pendapatan';

    protected $primaryKey = 'id_pendapatan';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = true;

    protected $fillable = [
        'id_pendapatan',
        'id_kategori',
        'sumber_pendapatan',
        'jumlah_pendapatan',
        'keterangan',
        'tanggal_pendapatan',
        'id_manajer_input',
        'id_manajer_update',
    ];

    protected $casts = [
        'tanggal_pendapatan' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'jumlah_pendapatan' => 'decimal:2',
    ];

    public function manajerInput(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_manajer_input', 'id_user');
    }

    public function manajerUpdate(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_manajer_update', 'id_user');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriPendapatan::class, 'id_kategori', 'id_kategori');
    }

    public function getRouteKeyName(): string
    {
        return 'id_pendapatan';
    }
}
