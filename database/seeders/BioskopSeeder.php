<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BioskopSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Studio
        $studios = [
            ['nama_studio' => 'Studio 1', 'kapasitas' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['nama_studio' => 'Studio 2', 'kapasitas' => 10, 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('studios')->insert($studios);

        // 2. Film
        $films = [
            ['judul'=>'Film A','genre'=>'Action','rating'=>'R','created_at'=>$now,'updated_at'=>$now],
            ['judul'=>'Film B','genre'=>'Comedy','rating'=>'PG-13','created_at'=>$now,'updated_at'=>$now],
            ['judul'=>'Film C','genre'=>'Horror','rating'=>'R','created_at'=>$now,'updated_at'=>$now],
        ];
        DB::table('films')->insert($films);

        // 3. Jadwal per film (2 jadwal per film per studio)
        $schedules = [];
        foreach(DB::table('films')->get() as $film){
            foreach(DB::table('studios')->get() as $studio){
                for($i=0;$i<2;$i++){
                    $schedules[] = [
                        'film_id' => $film->id,
                        'studio_id' => $studio->id,
                        'tanggal_waktu' => $now->copy()->addDays(rand(1,5))->addHours(rand(10,20)),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
        }
        DB::table('jadwals')->insert($schedules);

        // 4. Kursi per studio (A1–A5, B1–B5)
        $kursi = ['A1','A2','A3','A4','A5','B1','B2','B3','B4','B5'];
        foreach(DB::table('studios')->get() as $studio){
            foreach($kursi as $k){
                DB::table('seats')->insert([
                    'studio_id' => $studio->id,
                    'kode_kursi' => $k,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
