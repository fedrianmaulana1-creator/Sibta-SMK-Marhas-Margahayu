<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'nis_nip',
        'email',
        'password',
        'role',
        'kelas',
        'jenis_kelamin',
        'jurusan',           
        'kuota_bimbingan',   
        'guru_pembimbing_id',
        'is_siap_sidang',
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

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function pembimbing()
    {
        return $this->belongsTo(User::class, 'guru_pembimbing_id');
    }
    public function siswaBimbingan()
    {
        return $this->hasMany(User::class, 'guru_pembimbing_id');
    }
}