<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kursi extends Model
{
    protected $table = 'kursis'; // pastikan sama dgn nama tabel kamu
    protected $fillable = ['id_studio', 'nomor_kursi'];

   public function kursi()
{
    return $this->belongsTo(Kursi::class, 'id_kursi');
}


  public function studio()
    {
        return $this->belongsTo(Studio::class, 'id_studio');
    }

    public function booking()
    {
        return $this->hasMany(BookingKursi::class, 'id_kursi');
    }

}
