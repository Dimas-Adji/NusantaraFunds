<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu';

    protected $primaryKey = 'id_menu';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = true;

    protected $fillable = [
        'id_menu',
        'nama_menu',
        'id_kategori',
        'harga',
        'stok',
        'foto_menu',
        'id_manajer_input',
        'id_manajer_update',
        'is_deleted',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'is_deleted' => 'boolean',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriMenu::class, 'id_kategori', 'id_kategori');
    }

    public function manajerInput(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_manajer_input', 'id_user');
    }

    public function manajerUpdate(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_manajer_update', 'id_user');
    }

    public function getFotoMenuUrlAttribute(): ?string
    {
        if (!$this->foto_menu) {
            return null;
        }

        if (Storage::disk('public')->exists('menu/' . $this->foto_menu)) {
            return Storage::url('menu/' . $this->foto_menu);
        }

        $path = $this->foto_menu;

        if (str_contains($path, '/')) {
            return asset('php/' . ltrim($path, '/'));
        }

        return asset('php/uploads/menu/' . $path);
    }

    public function getRouteKeyName(): string
    {
        return 'id_menu';
    }
}
