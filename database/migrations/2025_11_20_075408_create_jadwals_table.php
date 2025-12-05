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
        Schema::create('jadwals', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('waktu_tayang', 100);
            $table->date('tanggal_tayang');
            $table->foreignId('id_studio')->constrained('studios')->onUpdate('cascade')->onDelete('cascade'); 
            $table->foreignId('id_flim')->constrained('flims')->onUpdate('cascade')->onDelete('cascade'); 
            $table->timestamps();
        }); 

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};
