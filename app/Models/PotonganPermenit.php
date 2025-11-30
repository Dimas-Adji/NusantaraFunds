<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PotonganPermenit extends Model
{
    use HasFactory;

    protected $table = 'potongan_permenit';

    protected $primaryKey = 'id_potongan';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id_potongan',
        'menit_ke',
        'jumlah_potongan',
        'id_manajer_input',
        'id_manajer_update',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'menit_ke' => 'integer',
        'jumlah_potongan' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
