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
    Schema::create('pemasukans', function (Blueprint $table) {
        $table->id();
        $table->dateTime('tanggal');
        $table->string('produk');
        $table->string('kategori');
        $table->integer('jumlah');
        $table->integer('harga_satuan');
        $table->integer('total');
        $table->string('metode_pembayaran');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemasukans');
    }
};
