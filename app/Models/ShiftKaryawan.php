<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ShiftKaryawan extends Model
{
    use HasFactory;

    protected $table = 'shift_karyawan';

    protected $primaryKey = 'id_shift';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = true;

    protected $fillable = [
        'id_shift',
        'nama_shift',
        'hari',
        'jam_masuk',
        'jam_keluar',
        'keterangan_shift',
        'tanggal_terjadi',
        'id_manajer_input',
        'id_manajer_update',
    ];

    protected $casts = [
        'jam_masuk' => 'datetime:H:i:s',
        'jam_keluar' => 'datetime:H:i:s',
        'tanggal_terjadi' => 'datetime',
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

    public function karyawans(): BelongsToMany
    {
        return $this->belongsToMany(Karyawan::class, 'karyawan_shift', 'id_shift', 'id_karyawan');
    }

    public function getRouteKeyName(): string
    {
        return 'id_shift';
    }
}
