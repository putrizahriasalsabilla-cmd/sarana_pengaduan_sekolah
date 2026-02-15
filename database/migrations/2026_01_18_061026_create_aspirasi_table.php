<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aspirasi', function (Blueprint $table) {
            $table->id();

            $table->enum('status', ['menunggu', 'proses', 'selesai'])
                  ->default('menunggu');

            $table->unsignedBigInteger('id_kategori');
            $table->unsignedBigInteger('id_inputaspirasi');
            $table->text('aspirasi');
            $table->date('tgl_aspirasi');
            $table->unsignedBigInteger('id_user')->nullable();

            $table->timestamps();

            // FOREIGN KEY
            $table->foreign('id_inputaspirasi')
                  ->references('id')
                  ->on('inputaspirasi')
                  ->onDelete('cascade');

            $table->foreign('id_user')
                  ->references('id')
                  ->on('user')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aspirasi');
    }
};
