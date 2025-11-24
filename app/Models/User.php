<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

/**
 * @property string $id_user
 */

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'user';

    protected $primaryKey = 'id_user';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id_user',
        'nama_depan',
        'nama_belakang',
        'no_hp',
        'email',
        'username',
        'password',
        'role',
        'status_verifikasi',
        'alasan_penolakan',
        'tanggal_verifikasi',
        'id_admin_verifikasi',
        'foto_profil',
        'alamat',
        'tanggal_daftar',
        'remember_token',
        'token_expiry',
        'is_deleted',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = [
        'full_name',
        'foto_profil_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_verifikasi' => 'datetime',
            'tanggal_daftar' => 'datetime',
            'token_expiry' => 'datetime',
            'password' => 'hashed',
            'is_deleted' => 'boolean',
        ];
    }

    public const ROLE_ADMIN = 'admin';
    public const ROLE_OWNER = 'owner';
    public const ROLE_MANAJER = 'manajer';
    public const ROLE_KASIR = 'kasir';

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(self::class, 'id_admin_verifikasi', 'id_user');
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->nama_depan} {$this->nama_belakang}");
    }

    public function getFotoProfilUrlAttribute(): string
    {
        if (!empty($this->foto_profil) && Storage::disk('public')->exists('profile/' . $this->foto_profil)) {
            return asset('storage/profile/' . $this->foto_profil);
        }

        if (Storage::disk('public')->exists('profile/default/profile.png')) {
            return asset('storage/profile/default/profile.png');
        }

        if (Storage::disk('public')->exists('profile/profile.png')) {
            return asset('storage/profile/profile.png');
        }

        if (Storage::disk('public')->exists('profile/default.png')) {
            return asset('storage/profile/default.png');
        }

        return asset('php/assets/img/pp.png');
    }
}
