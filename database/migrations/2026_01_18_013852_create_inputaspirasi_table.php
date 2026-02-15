<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inputaspirasi', function (Blueprint $table) {
            $table->id();

            // nisn string
            $table->string('nisn');

            $table->foreignId('id_kategori')
                  ->constrained('kategori')
                  ->cascadeOnDelete();

            $table->string('lokasi');
            $table->text('keterangan');
            $table->date('tgl_input');

            $table->timestamps();

            // FK MANUAL ke siswa.nisn
            $table->foreign('nisn')
                  ->references('nisn')
                  ->on('siswa')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inputaspirasi');
    }
};
