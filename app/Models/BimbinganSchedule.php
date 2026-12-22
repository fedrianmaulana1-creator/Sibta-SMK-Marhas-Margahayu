<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BimbinganSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'guru_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'kuota',
        'status',
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }
    public function bookings()
    {
        return $this->hasMany(BimbinganBooking::class, 'schedule_id');
    }
    public function booking()
    {
        return $this->hasOne(BimbinganBooking::class, 'schedule_id');
    }
}