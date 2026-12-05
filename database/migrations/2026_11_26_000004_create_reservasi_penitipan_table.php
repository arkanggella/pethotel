<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Buat tabel reservasi_penitipan
    public function up()
    {
        Schema::create('reservasi_penitipan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hewan_id')->constrained('hewan')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nomor_kandang', 10);
            $table->date('tanggal_masuk');
            $table->date('tanggal_keluar');
            $table->string('paket_layanan', 20);
            $table->boolean('grooming')->default(false);
            $table->text('makanan_khusus')->nullable();
            $table->unsignedBigInteger('total_biaya');
            $table->string('status', 20)->default('aktif');
            $table->timestamps();
        });
    }

    // Hapus tabel reservasi_penitipan jika di-rollback
    public function down()
    {
        Schema::dropIfExists('reservasi_penitipan');
    }
};