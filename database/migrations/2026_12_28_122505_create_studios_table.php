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
    Schema::create('studios', function (Blueprint $table) {
        $table->id();
        $table->string('id_studio')->unique();
        $table->string('nama_studio');
        $table->string('tipe_ruangan');
        $table->integer('harga_per_jam');
        $table->boolean('tersedia')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('studios');
    }
};
