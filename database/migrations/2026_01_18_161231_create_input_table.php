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
        Schema::create('input', function (Blueprint $table) {
            $table->id();

            // ✅ TAMBAHAN: id_user
            $table->unsignedBigInteger('id_user');

            $table->string('nisn');                   // NISN siswa
            $table->unsignedBigInteger('id_kategori'); // id kategori
            $table->string('lokasi');
            $table->text('keterangan');
            $table->date('tanggal_input');            // tanggal input
            $table->timestamps();

            // FOREIGN KEY (yang sudah ada)
            $table->foreign('nisn')
                  ->references('nisn')
                  ->on('siswa')
                  ->onDelete('cascade');

            // ✅ FOREIGN KEY BARU (id_user)
            $table->foreign('id_user')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('input');
    }
};
