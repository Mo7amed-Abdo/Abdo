<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductPricingTier extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'tier_label',
        'min_qty',
        'max_qty',
        'moq',
        'factory_price_usd',
        'supplier_price_usd',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'min_qty' => 'integer',
            'max_qty' => 'integer',
            'moq' => 'integer',
            'factory_price_usd' => 'decimal:2',
            'supplier_price_usd' => 'decimal:2',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function isQuantityValid(int $quantity): bool
    {
        if ($quantity < $this->moq) {
            return false;
        }

        if ($this->max_qty !== null && $quantity > $this->max_qty) {
            return false;
        }

        return true;
    }

    public function getPriceForType(string $type): float
    {
        return $type === 'factory' 
            ? (float) $this->factory_price_usd 
            : (float) $this->supplier_price_usd;
    }
}
