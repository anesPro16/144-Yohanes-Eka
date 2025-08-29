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
        // $columns = Schema::connection('mysql')->getColumns('pengguna');
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 20);
            $table->string('email', 35);
            $table->string('password');
            $table->string('alamat', 35);
            $table->bigInteger('no_telepon');
            $table->string('pekerjaan', 22);
            $table->integer('gaji');
            $table->bigInteger('no_rekening');
            $table->string('foto', 65);
            $table->string('foto_ktp', 65);
            $table->integer('role');
            //
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
