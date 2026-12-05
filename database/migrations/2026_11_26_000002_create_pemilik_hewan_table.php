<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Buat tabel pemilik_hewan
    public function up()
    {
        Schema::create('pemilik_hewan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('no_hp', 20);
            $table->string('email')->nullable()->unique();
            $table->string('alamat')->nullable();
            $table->timestamps();
        });
    }

    // Hapus tabel pemilik_hewan jika di-rollback
    public function down()
    {
        Schema::dropIfExists('pemilik_hewan');
    }
};