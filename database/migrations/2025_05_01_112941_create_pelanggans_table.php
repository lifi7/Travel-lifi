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
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id();
            $table->string('pesanan_id'); 
            $table->foreign('pesanan_id')->references('pesanan_id')->on('pesanans')->onDelete('cascade');  
            $table->string('name');
            $table->string('phone');
            $table->string('alamat_keberangkatan');
            $table->string('alamat_tujuan');
            $table->string('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggans');
    }
};
