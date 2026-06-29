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
Schema::create('bantuan_item', function (Blueprint $table) {
    $table->id();
    $table->foreignId('bantuan_id')->constrained('bantuan')->onDelete('cascade');
    $table->foreignId('item_bantuan_id')->constrained('item_bantuan')->onDelete('cascade');
    $table->decimal('jumlah', 10, 2)->default(1);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bantuan_item');
    }
};
