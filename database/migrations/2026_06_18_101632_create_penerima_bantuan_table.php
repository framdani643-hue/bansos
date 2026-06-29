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
Schema::create('penerima_bantuan', function (Blueprint $table) {
    $table->id();
    $table->foreignId('hasil_saw_id')->constrained('hasil_saw')->onDelete('cascade');
    $table->foreignId('bantuan_id')->constrained('bantuan')->onDelete('cascade');
    $table->date('tanggal_tetap')->nullable();
    $table->enum('status', ['menunggu', 'disetujui', 'disalurkan'])->default('menunggu');
    $table->string('verifikasi_token', 32)->nullable()->unique();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penerima_bantuan');
    }
};
