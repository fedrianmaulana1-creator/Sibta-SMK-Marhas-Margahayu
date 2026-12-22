<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BimbinganBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_id',
        'siswa_id',
        'status',
        'catatan_siswa',
        'catatan_guru',
        'hidden_by_guru',
    ];

    public function schedule()
    {
        return $this->belongsTo(BimbinganSchedule::class, 'schedule_id');
    }

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
}