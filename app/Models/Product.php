<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'factory_price',
        'supplier_price',
        'moq',
        'stock',
        'sku',
        'category_id',
        'supplier_id',
        'image',
        'images',
        'price_type',
        'is_featured',
        'is_bestseller',
        'is_active',
        'view_count',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'factory_price' => 'decimal:2',
            'supplier_price' => 'decimal:2',
            'moq' => 'integer',
            'images' => 'array',
            'is_featured' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_active' => 'boolean',
            'view_count' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function pricingTiers(): HasMany
    {
        return $this->hasMany(ProductPricingTier::class)->where('is_active', true)->orderBy('sort_order');
    }

    public function allPricingTiers(): HasMany
    {
        return $this->hasMany(ProductPricingTier::class)->orderBy('sort_order');
    }

    public function getApplicableTier(int $quantity): ?ProductPricingTier
    {
        return $this->pricingTiers()
            ->where('moq', '<=', $quantity)
            ->where(function ($query) use ($quantity) {
                $query->whereNull('max_qty')
                    ->orWhere('max_qty', '>=', $quantity);
            })
            ->orderBy('min_qty', 'desc')
            ->first();
    }

    public function getLowestTier(): ?ProductPricingTier
    {
        return $this->pricingTiers()->orderBy('min_qty', 'asc')->first();
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(Reaction::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function incrementViews(): void
    {
        $this->increment('view_count');
    }
}
