<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Pengeluaran extends Model
{
    use HasFactory;

    protected $table = 'pengeluaran';

    protected $primaryKey = 'id_pengeluaran';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = true;

    protected $fillable = [
        'id_pengeluaran',
        'tanggal',
        'id_kategori',
        'id_transaksi_pembelian',
        'nama_pengeluaran',
        'keterangan',
        'jumlah',
        'foto_bukti',
        'tanggal_terjadi',
        'id_manajer_input',
        'id_manajer_update',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'tanggal_terjadi' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'jumlah' => 'decimal:2',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriPengeluaran::class, 'id_kategori', 'id_kategori');
    }

    public function manajerInput(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_manajer_input', 'id_user');
    }

    public function manajerUpdate(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_manajer_update', 'id_user');
    }

    public function getFotoBuktiUrlAttribute(): ?string
    {
        if (!$this->foto_bukti) {
            return null;
        }

        if (Storage::disk('public')->exists('pengeluaran/' . $this->foto_bukti)) {
            return Storage::url('pengeluaran/' . $this->foto_bukti);
        }

        return asset('uploads/pengeluaran/' . $this->foto_bukti);
    }

    public function getRouteKeyName(): string
    {
        return 'id_pengeluaran';
    }
}
