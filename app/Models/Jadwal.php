<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwals';

    protected $fillable = [
        'id_flim',
        'id_studio',
        'tanggal_tayang',
        'waktu_tayang',
    ];

    public function flim()
    {
        return $this->belongsTo(Flim::class, 'id_flim');
    }

    public function studio()
    {
        return $this->belongsTo(Studio::class, 'id_studio');
    }
}
