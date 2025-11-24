<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GajiBulanan extends Model
{
    use HasFactory;

    protected $table = 'gaji_bulanan';

    protected $primaryKey = 'id_gaji';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id_gaji',
        'id_karyawan',
        'bulan',
        'gaji_pokok',
        'tunjangan',
        'total_bonus',
        'total_potongan',
        'gaji_bersih',
    ];

    protected $casts = [
        'bulan' => 'date',
        'gaji_pokok' => 'decimal:2',
        'tunjangan' => 'decimal:2',
        'total_bonus' => 'decimal:2',
        'total_potongan' => 'decimal:2',
        'gaji_bersih' => 'decimal:2',
    ];

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }
}
