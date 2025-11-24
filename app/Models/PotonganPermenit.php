<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PotonganPermenit extends Model
{
    use HasFactory;

    protected $table = 'potongan_permenit';

    protected $primaryKey = 'id_permenit';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id_permenit',
        'id_karyawan',
        'nominal_permenit',
        'id_manajer_input',
        'id_manajer_update',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'nominal_permenit' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }
}
