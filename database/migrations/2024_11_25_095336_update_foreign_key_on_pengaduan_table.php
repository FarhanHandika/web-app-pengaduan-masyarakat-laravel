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
        Schema::table('pengaduan', function (Blueprint $table) {
            // Hapus constraint foreign key lama
            $table->dropForeign(['nik']);

            // Tambahkan foreign key baru dengan ON UPDATE CASCADE
            $table->foreign('nik')
                  ->references('nik')->on('masyarakat')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaduan', function (Blueprint $table) {
            // Hapus foreign key baru
            $table->dropForeign(['nik']);

            // Kembalikan foreign key ke aturan awal
            $table->foreign('nik')
                  ->references('nik')->on('masyarakat');
        });
    }
};
