<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();

            // kolom
            $table->unsignedBigInteger('id_aspirasi');
            $table->text('isi');

            $table->timestamps();

            // FK ke aspirasi
            $table->foreign('id_aspirasi')
                  ->references('id')
                  ->on('aspirasi')
                  ->onDelete('cascade');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
};