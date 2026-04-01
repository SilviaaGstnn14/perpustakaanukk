<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategoribuku_relasis', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('BukuID');
            $table->unsignedBigInteger('KategoriBukuID');

            // foreign key buku
            $table->foreign('BukuID')
                  ->references('BukuID')
                  ->on('bukus')
                  ->cascadeOnDelete();

            // foreign key kategori
            $table->foreign('KategoriBukuID')
                  ->references('KategoriBukuID')
                  ->on('kategori_bukus')
                  ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategoribuku_relasis');
    }
};