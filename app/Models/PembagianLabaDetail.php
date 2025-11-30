<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembagianLabaDetail extends Model
{
    use HasFactory;

    protected $table = 'pembagian_laba_detail';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'id_pembagian_laba',
        'id_user',
        'role',
        'jumlah',
        'persen',
        'tipe_pembagian',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'persen' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the pembagian laba that owns the detail.
     */
    public function pembagianLaba(): BelongsTo
    {
        return $this->belongsTo(PembagianLaba::class, 'id_pembagian_laba', 'id');
    }

    /**
     * Get the user that owns the detail.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Scope to get by user.
     */
    public function scopeByUser($query, string $userId)
    {
        return $query->where('id_user', $userId);
    }

    /**
     * Scope to get by role.
     */
    public function scopeByRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Scope to get by tipe pembagian.
     */
    public function scopeByTipe($query, string $tipe)
    {
        return $query->where('tipe_pembagian', $tipe);
    }
}
