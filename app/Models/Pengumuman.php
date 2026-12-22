<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumumen';

    protected $fillable = [
        'user_id',
        'judul',
        'isi',
        'file_path',
        'file_name',
        'target_role',
        'prioritas',
        'is_active',
    ];

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}