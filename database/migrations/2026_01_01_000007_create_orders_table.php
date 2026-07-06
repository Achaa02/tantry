<?php
// database/migrations/2026_01_01_000007_create_orders_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('order_number')->unique();
            $table->enum('type', ['dine_in', 'takeaway', 'delivery'])->default('dine_in');
            $table->foreignId('table_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('address_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('order_date')->useCurrent();
            $table->enum('status', [
                'pending', 'confirmed', 'preparing', 'ready', 
                'delivering', 'completed', 'cancelled'
            ])->default('pending');
            $table->decimal('subtotal', 15, 2);
            $table->decimal('tax', 15, 2)->default(0);
            $table->decimal('delivery_fee', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('total', 15, 2);
            $table->enum('payment_status', ['unpaid', 'paid', 'refunded'])->default('unpaid');
            $table->string('payment_method')->nullable();
            $table->text('notes')->nullable();
            $table->string('promo_code')->nullable();
            $table->integer('points_used')->default(0);
            $table->integer('points_earned')->default(0);
            $table->json('customizations')->nullable(); // Customisasi pesanan
            $table->timestamps();
            
            $table->index(['customer_id', 'status', 'order_date']);
            $table->index('order_number');
            $table->index(['type', 'payment_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};