<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriPengeluaran extends Model
{
    use HasFactory;

    protected $table = 'kategori_pengeluaran';

    protected $primaryKey = 'id_kategori';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id_kategori',
        'nama_kategori',
        'id_manajer_input',
        'id_manajer_update',
    ];

    public function pengeluaran(): HasMany
    {
        return $this->hasMany(Pengeluaran::class, 'id_kategori', 'id_kategori');
    }
}
