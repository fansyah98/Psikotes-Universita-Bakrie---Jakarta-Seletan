<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingKursi extends Model
{
    protected $table = 'booking_kursis';

    protected $fillable = [
       'booking_code',
        'nama_pemesan',
        'id_jadwal',
        'id_kursi',
    ];

    public function studio()
    {
        return $this->belongsTo(Studio::class, 'id_studio');
    }

    public function flim()
    {
        return $this->belongsTo(Flim::class, 'id_flim');
    }

    public function kursi()
    {
        return $this->belongsTo(Kursi::class, 'id_kursi');
    }
}

