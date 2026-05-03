<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->foreignId('pricing_tier_id')->nullable()->after('product_id')->constrained('product_pricing_tiers')->onDelete('set null');
            $table->decimal('unit_price', 10, 2)->nullable()->after('quantity');
            $table->enum('price_type', ['factory', 'supplier', 'both'])->default('supplier')->after('unit_price');
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropForeign(['pricing_tier_id']);
            $table->dropColumn(['pricing_tier_id', 'unit_price', 'price_type']);
        });
    }
};
