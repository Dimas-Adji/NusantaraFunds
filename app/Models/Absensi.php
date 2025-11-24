<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';

    protected $primaryKey = 'id_absensi';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id_absensi',
        'id_karyawan',
        'tanggal',
        'jam_masuk',
        'status_hadir',
        'keterangan_absen',
        'terlambat_menit',
        'potongan_terlambat',
        'potongan_absen',
        'jenis_absen',
        'bukti_sakit',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam_masuk' => 'datetime:H:i:s',
        'terlambat_menit' => 'integer',
        'potongan_terlambat' => 'decimal:2',
        'potongan_absen' => 'decimal:2',
    ];

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }

    public function getBuktiSakitUrlAttribute(): ?string
    {
        if (!$this->bukti_sakit) {
            return null;
        }

        $path = $this->bukti_sakit;

        if (Storage::disk('public')->exists('bukti_sakit/' . $path)) {
            return Storage::url('bukti_sakit/' . $path);
        }

        if (str_contains($path, '/')) {
            return asset('php/' . ltrim($path, '/'));
        }

        return asset('php/uploads/bukti_sakit/' . $path);
    }
}
