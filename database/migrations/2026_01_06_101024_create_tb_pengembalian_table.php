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
    Schema::create('tb_pengembalian', function (Blueprint $table) {
        $table->id();
        $table->foreignId('peminjaman_id')
              ->constrained('tb_peminjaman')
              ->cascadeOnDelete();
        $table->date('tanggal_kembali');
        $table->integer('terlambat')->default(0); // jumlah hari
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_pengembalian');
    }
};
