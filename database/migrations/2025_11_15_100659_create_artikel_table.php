<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artikel', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('gambar_1')->nullable();
            $table->date('tanggal')->nullable();
            $table->string('penulis')->nullable();
            $table->text('deskripsi_1')->nullable();
            $table->string('materi_pdf')->nullable();
            $table->string('gambar_2')->nullable();
            $table->text('deskripsi_2')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artikel');
    }
};
