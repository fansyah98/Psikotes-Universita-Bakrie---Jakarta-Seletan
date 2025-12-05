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
         Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_jadwal');    // FK ke jadwal
            $table->unsignedBigInteger('id_booking'); // FK ke booked_kursis
            $table->string('nama');
            $table->string('kodebooking')->unique();
            $table->timestamps();

            // Pastikan tabel jadwal dan booked_kursis sudah ada dan idnya BIGINT UNSIGNED
            $table->foreign('id_jadwal')
                  ->references('id')
                  ->on('jadwals')        // sesuaikan nama tabel jadwal
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('id_booking')
                  ->references('id')
                  ->on('booking_kursis')  // pastikan tabel booked_kursis ada
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->engine = 'InnoDB';
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
