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
 Schema::create('distribusi', function (Blueprint $table) {
    $table->id();
    $table->foreignId('penerima_bantuan_id')->constrained('penerima_bantuan')->onDelete('cascade');
    $table->foreignId('petugas_id')->constrained('users')->onDelete('cascade');
    $table->date('tanggal_distribusi');
    $table->string('bukti_foto')->nullable();
    $table->text('catatan')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distribusi');
    }
};
