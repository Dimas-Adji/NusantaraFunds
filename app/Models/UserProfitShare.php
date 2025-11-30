<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfitShare extends Model
{
    use HasFactory;

    protected $table = 'user_profit_share';
    protected $primaryKey = 'id_share';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id_share',
        'id_user',
        'role',
        'persen',
        'aktif',
    ];

    protected $casts = [
        'persen' => 'decimal:2',
        'aktif' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that owns the profit share.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Get total amount received by this user from profit sharing.
     */
    public function getTotalDiterimaAttribute(): float
    {
        return PembagianLabaDetail::where('id_user', $this->id_user)
                                   ->sum('jumlah');
    }

    /**
     * Scope to get only active profit shares.
     */
    public function scopeActive($query)
    {
        return $query->where('aktif', true);
    }

    /**
     * Scope to get by role.
     */
    public function scopeByRole($query, string $role)
    {
        return $query->where('role', $role);
    }
}
