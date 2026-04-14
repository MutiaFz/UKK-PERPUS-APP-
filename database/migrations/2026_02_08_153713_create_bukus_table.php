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
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('penulis');
            $table->date('tahun_terbit')->nullable();
            $table->string('isbn')->unique();
            $table->text('deskripsi')->nullable();
            $table->integer('stok')->default(0);
            $table->string('cover_image')->nullable();
            $table->unsignedBigInteger('kategori_id'); // Foreign key column
            $table->timestamps();

            // Add foreign key constraint
            $table->foreign('kategori_id')->references('id')->on('kategoris')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};
