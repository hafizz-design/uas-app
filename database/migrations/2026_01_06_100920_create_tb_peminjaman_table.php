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
    Schema::create('tb_peminjaman', function (Blueprint $table) {
        $table->id();
        $table->foreignId('anggota_id')->constrained('tb_anggota')->cascadeOnDelete();
        $table->foreignId('buku_id')->constrained('tb_buku')->cascadeOnDelete();
        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali');
        $table->enum('status', ['dipinjam', 'dikembalikan'])
      ->default('dipinjam');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_peminjaman');
    }
};
