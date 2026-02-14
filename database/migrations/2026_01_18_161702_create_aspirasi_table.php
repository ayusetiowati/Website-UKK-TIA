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
        Schema::create('aspirasi', function (Blueprint $table) {
            $table->id('id_aspirasi');          // primary key custom
            $table->enum('status', ['menunggu', 'proses', 'selesai'])->default('menunggu');
            $table->unsignedBigInteger('id_kategori');
            $table->unsignedBigInteger('id_input');
            $table->text('aspirasi');
            $table->date('tanggal_aspirasi');
            $table->unsignedBigInteger('id_user');
            $table->timestamps();

            // Optional: foreign key
            $table->foreign('id_kategori')->references('id')->on('kategori')->onDelete('cascade');
            $table->foreign('id_input')->references('id')->on('input')->onDelete('cascade');
            $table->foreign('id_user')->references('id_user')->on('user')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirasi');
    }
};
