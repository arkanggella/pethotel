<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Buat tabel hewan beserta relasi ke pemilik_hewan
    public function up()
    {
        Schema::create('hewan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemilik_id')->constrained('pemilik_hewan')->cascadeOnDelete();
            $table->string('nama', 100);
            $table->string('jenis', 30);
            $table->string('ras', 100)->nullable();
            $table->text('catatan_khusus')->nullable();
            $table->timestamps();
        });
    }

    // Hapus tabel hewan jika di-rollback
    public function down()
    {
        Schema::dropIfExists('hewan');
    }
};