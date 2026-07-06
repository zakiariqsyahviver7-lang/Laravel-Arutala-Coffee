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
    Schema::create('pengeluarans', function (Blueprint $table) {
        $table->id();
        $table->dateTime('tanggal');
        $table->string('nama_bahan');
        $table->string('kategori');
        $table->integer('jumlah');
        $table->string('satuan');
        $table->integer('harga_satuan');
        $table->integer('total');
        $table->string('supplier')->nullable();
        $table->string('metode_pembayaran');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengeluarans');
    }
};
