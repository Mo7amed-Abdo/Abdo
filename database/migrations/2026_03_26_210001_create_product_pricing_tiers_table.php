<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_pricing_tiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('tier_label', 50); // e.g., "100-500 units"
            $table->integer('min_qty'); // Range start
            $table->integer('max_qty')->nullable(); // Range end (NULL = unlimited)
            $table->integer('moq'); // Actual minimum order quantity
            $table->decimal('factory_price_usd', 10, 2);
            $table->decimal('supplier_price_usd', 10, 2);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            
            $table->index(['product_id', 'min_qty']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_pricing_tiers');
    }
};
