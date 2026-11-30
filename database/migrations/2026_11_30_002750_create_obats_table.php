<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obats', function (Blueprint $table) {
            $table->id();
            $table->string('nama_obat', 100)->unique();
            $table->string('kategori', 50);
            $table->unsignedInteger('jumlah_stok');
            $table->string('satuan', 20);
            $table->dateTime('tanggal_kadaluarsa')->nullable();
            $table->string('gambar_obat', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obats');
    }
};
