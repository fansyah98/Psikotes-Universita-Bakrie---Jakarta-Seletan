<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flim extends Model
{
    protected $fillable = [
        'judul',
        'genre',
        'rating',
        'tahun',
    ];

    // Film punya banyak jadwal
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'id_flim');
    }
}
