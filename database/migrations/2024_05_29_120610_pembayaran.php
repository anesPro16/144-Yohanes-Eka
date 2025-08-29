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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('id_pinjaman');
            $table->foreign('id_pinjaman')->references('id')->on('pinjaman')->onDelete('cascade')->onUpdate('cascade');
            $table->bigInteger('jumlah_bayar');
            // $table->integer('sisa_angsuran');
            $table->timestamp('waktu_bayar');
            $table->string('metode_bayar', 16);
            $table->string('status', 12);
            $table->string('bukti_bayar', 65)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
