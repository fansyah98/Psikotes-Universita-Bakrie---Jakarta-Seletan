<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('booking_kursis', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('id_jadwal'); // harus sama tipe dengan jadwals.id
        $table->unsignedBigInteger('id_kursi');  // harus sama tipe dengan seats.id
        $table->string('nama_pemesan');
        $table->string('booking_code');
        $table->timestamps();

        $table->foreign('id_jadwal')
            ->references('id')
            ->on('jadwals')  // pastikan nama tabel benar
            ->onDelete('cascade');

        $table->foreign('id_kursi')
            ->references('id')
            ->on('kursis')
            ->onDelete('cascade');
        
        $table->engine = 'InnoDB';
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_kursis');
    }
};
