<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'karyawan';

    protected $primaryKey = 'id_karyawan';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id_karyawan',
        'nama',
        'no_hp',
        'email',
        'alamat',
        'poto_profile',
        'status_aktif',
        'id_jabatan',
        'id_user',
        'tanggal_bergabung',
        'id_manajer_input',
        'id_manajer_update',
        'created_at',
        'update_at',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
        'tanggal_bergabung' => 'datetime',
        'created_at' => 'datetime',
        'update_at' => 'datetime',
    ];

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan', 'id_jabatan');
    }

    public function manajerInput(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_manajer_input', 'id_user');
    }

    public function manajerUpdate(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_manajer_update', 'id_user');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function shifts(): BelongsToMany
    {
        return $this->belongsToMany(ShiftKaryawan::class, 'karyawan_shift', 'id_karyawan', 'id_shift')
            ->withPivot(['tanggal', 'id_manajer_input', 'id_manajer_update']);
    }

    public function getFotoProfilUrlAttribute(): ?string
    {
        if (!$this->poto_profile) {
            return null;
        }

        if (Storage::disk('public')->exists('karyawan/' . $this->poto_profile)) {
            return Storage::url('karyawan/' . $this->poto_profile);
        }

        $path = $this->poto_profile;

        if (str_contains($path, '/')) {
            return asset('php/' . ltrim($path, '/'));
        }

        return asset('php/uploads/karyawan/' . $path);
    }

    public function getMasaKerjaBulanAttribute(): ?int
    {
        if (!$this->tanggal_bergabung) {
            return null;
        }

        $mulai = $this->tanggal_bergabung instanceof Carbon
            ? $this->tanggal_bergabung
            : Carbon::parse($this->tanggal_bergabung);

        return $mulai->diffInMonths(Carbon::now());
    }

    public function getGajiPokokAttribute(): float
    {
        $jabatan = $this->jabatan;

        if (!$jabatan || $jabatan->gaji_pokok_dasar === null) {
            return 0.0;
        }

        $gajiDasar = (float) $jabatan->gaji_pokok_dasar;
        $periodeBulan = (int) ($jabatan->periode_kenaikan_bulan ?? 0);
        $persen = (float) ($jabatan->persentase_kenaikan ?? 0);

        $masaKerjaBulan = $this->masa_kerja_bulan ?? 0;

        if ($periodeBulan <= 0 || $persen <= 0 || $masaKerjaBulan <= 0) {
            return $gajiDasar;
        }

        $interval = intdiv($masaKerjaBulan, $periodeBulan);

        if ($interval <= 0) {
            return $gajiDasar;
        }

        $kenaikanPerInterval = $gajiDasar * ($persen / 100);
        $totalKenaikan = $kenaikanPerInterval * $interval;

        return $gajiDasar + $totalKenaikan;
    }

    public function getTunjanganAttribute(): float
    {
        $jabatan = $this->jabatan;

        if (!$jabatan || $jabatan->tunjangan_dasar === null) {
            return 0.0;
        }

        return (float) $jabatan->tunjangan_dasar;
    }

    public function getTotalGajiAttribute(): float
    {
        return $this->gaji_pokok + $this->tunjangan;
    }

    public function getRouteKeyName(): string
    {
        return 'id_karyawan';
    }
}
