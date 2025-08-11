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
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->string('pesanan_id'); 
            $table->foreign('pesanan_id')->references('pesanan_id')->on('pesanans')->onDelete('cascade');
            $table->string('nama_pengirim');
            $table->string('no_pengirim');
            $table->string('alamat_pengirim');
            $table->string('nama_penerima');
            $table->string('no_penerima');
            $table->string('alamat_penerima'); 
            $table->string('ukuran_paket');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
