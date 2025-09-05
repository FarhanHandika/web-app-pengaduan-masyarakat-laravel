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
        Schema::table('tanggapan', function (Blueprint $table) {
            // Hapus foreign key lama
            $table->dropForeign(['id_petugas']);

            // Tambahkan foreign key baru dengan ON UPDATE CASCADE
            $table->foreign('id_petugas')
                  ->references('id_petugas')->on('petugas')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
                });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tanggapan', function (Blueprint $table) {
            // Hapus foreign key baru
            $table->dropForeign(['id_petugas']);

            // Kembalikan foreign key ke aturan awal
            $table->foreign('id_petugas')
                  ->references('id_petugas')->on('petugas');
        });
    }
};
