<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    use HasFactory;

    protected $table = 'jabatan';

    protected $primaryKey = 'id_jabatan';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id_jabatan',
        'nama_jabatan',
        'gaji_pokok_dasar',
        'tunjangan_dasar',
        'periode_kenaikan_bulan',
        'persentase_kenaikan',
        'id_manajer_input',
        'id_manajer_update',
    ];

    protected $casts = [
        'gaji_pokok_dasar' => 'decimal:2',
        'tunjangan_dasar' => 'decimal:2',
        'periode_kenaikan_bulan' => 'integer',
        'persentase_kenaikan' => 'decimal:2',
    ];

    public function karyawan(): HasMany
    {
        return $this->hasMany(Karyawan::class, 'id_jabatan', 'id_jabatan');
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
