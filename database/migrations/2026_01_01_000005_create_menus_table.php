<?php
// database/migrations/2026_01_01_000005_create_menus_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 15, 2);
            $table->decimal('discount_price', 15, 2)->nullable();
            $table->integer('prep_time')->default(15);
            $table->integer('stock')->default(0);
            $table->boolean('is_available')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_popular')->default(false);
            $table->string('image')->nullable();
            $table->json('images')->nullable();
            $table->string('variant')->nullable(); // Untuk varian: Regular, Large, Extra Large
            $table->json('customizations')->nullable(); // Untuk customisasi: ['extra cheese', 'thin crust', dll]
            $table->timestamps();
            
            $table->index(['category_id', 'is_available']);
            $table->index(['category_id', 'is_featured']);
            $table->fullText(['name', 'description']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};