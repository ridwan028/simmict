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
        Schema::create('aset_tabel', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->string('asal_aset');
            $table->enum('kategori', ['elektronik', 'perkakas', 'lainnya']);
            $table->integer('aktif');
            $table->integer('rusak');
            $table->integer('maintenance')->nullable();
            $table->integer('total');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_tabel');
    }
};
