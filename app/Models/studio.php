<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Studio extends Model
{
    protected $fillable = ['nama_studio'];
    
    public function kursi()
    {
        return $this->hasMany(Kursi::class, 'id_studio');
    }

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'id_studio');
    }

     public function isFull()
    {
        return $this->booking()->count() >= $this->kapasitas;
    }
}
