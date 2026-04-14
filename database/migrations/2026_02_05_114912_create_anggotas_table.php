<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // UBAH 'anggotas' JADI 'anggota'
        Schema::create('anggota', function (Blueprint $table) {
            $table->id();
            
            // Pastikan pakai 'id_user' (bukan user_id) agar sesuai Controller & Model
            $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
            
            $table->string('nama');
            $table->string('kelas')->nullable();
            $table->string('no_telepon')->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        // UBAH JUGA DI SINI
        Schema::dropIfExists('anggota');
    }
};
