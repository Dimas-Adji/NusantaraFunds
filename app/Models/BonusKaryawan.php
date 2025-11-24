<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BonusKaryawan extends Model
{
    use HasFactory;

    protected $table = 'bonus_karyawan';

    protected $primaryKey = 'id_bonus';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = true;

    protected $fillable = [
        'id_bonus',
        'id_karyawan',
        'jumlah_bonus',
        'bulan',
        'tipe_bonus',
        'keterangan_bonus',
        'tanggal_terjadi',
        'id_manajer_input',
        'id_manajer_update',
    ];

    protected $casts = [
        'jumlah_bonus' => 'decimal:2',
        'bulan' => 'date',
        'tanggal_terjadi' => 'datetime',
    ];

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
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
