<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PembagianLaba extends Model
{
    use HasFactory;

    protected $table = 'pembagian_laba';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'tanggal_awal',
        'tanggal_akhir',
        'total_pendapatan',
        'total_pengeluaran',
        'laba_rugi',
        'total_pembagian',
        'sisa_laba',
        'catatan',
        'created_by',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'tanggal_awal' => 'date',
        'tanggal_akhir' => 'date',
        'total_pendapatan' => 'decimal:2',
        'total_pengeluaran' => 'decimal:2',
        'laba_rugi' => 'decimal:2',
        'total_pembagian' => 'decimal:2',
        'sisa_laba' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the details for the pembagian laba.
     */
    public function details(): HasMany
    {
        return $this->hasMany(PembagianLabaDetail::class, 'id_pembagian_laba', 'id');
    }

    /**
     * Get the user who created the pembagian laba.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }

    /**
     * Scope to get by date range.
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->where('tanggal_awal', '>=', $startDate)
                    ->where('tanggal_akhir', '<=', $endDate);
    }

    /**
     * Scope to get by creator.
     */
    public function scopeByCreator($query, string $creatorId)
    {
        return $query->where('created_by', $creatorId);
    }
}
