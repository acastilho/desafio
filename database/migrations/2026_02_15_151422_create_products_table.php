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
    Schema::create('products', function (Blueprint $table) {
        $table->uuid('id')->primary(); // Requisito: UUID
        $table->string('sku')->unique(); // Requisito: SKU Único
        $table->string('name');
        $table->text('description')->nullable();
        $table->decimal('price', 12, 2);
        $table->string('category')->index();
        $table->enum('status', ['active', 'inactive'])->default('active');
        $table->softDeletes(); // Diferencial: Soft Delete
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
