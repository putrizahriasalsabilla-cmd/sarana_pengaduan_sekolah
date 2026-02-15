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
        Schema::table('user', function (Blueprint $table) {
            // Cek dulu kalau kolom 'nisn' belum ada
            if (!Schema::hasColumn('user', 'nisn')) {
                $table->string('nisn')->nullable()->after('role');

                // Opsional: buat foreign key ke tabel siswa
                $table->foreign('nisn')
                      ->references('nisn')
                      ->on('siswa')
                      ->onDelete('set null'); // kalau siswa dihapus, nisn di user jadi null
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user', function (Blueprint $table) {
            // Hapus foreign key dulu
            if (Schema::hasColumn('user', 'nisn')) {
                $table->dropForeign(['nisn']);
                $table->dropColumn('nisn');
            }
        });
    }
};
