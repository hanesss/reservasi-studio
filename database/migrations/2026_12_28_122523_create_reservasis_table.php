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
    Schema::create('reservasis', function (Blueprint $table) {
        $table->id();
        $table->string('id_reservasi')->unique();
        $table->foreignId('studio_id')->constrained('studios')->onDelete('cascade');
        $table->foreignId('pelanggan_id')->constrained('pelanggans')->onDelete('cascade');
        $table->date('tanggal');
        $table->time('jam_mulai');
        $table->integer('durasi');
        $table->integer('total_biaya');
        $table->string('status_reservasi')->default('Booking');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};
