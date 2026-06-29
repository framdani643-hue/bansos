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
Schema::create('hasil_saw', function (Blueprint $table) {
    $table->id();
    $table->foreignId('masyarakat_id')->constrained('masyarakat')->onDelete('cascade');
    $table->decimal('nilai_akhir', 8, 4)->default(0);
    $table->integer('ranking')->nullable();
    $table->boolean('status_layak')->default(false);
    $table->string('periode'); // contoh: 2025-01
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_saw');
    }
};
