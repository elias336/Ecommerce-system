<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * =========================
     * Primary Key Configuration
     * =========================
     */
    protected $primaryKey = 'product_id';
    public $incrementing = true;
    protected $keyType = 'int';

    /**
     * =========================
     * Mass Assignment
     * =========================
     */
    protected $fillable = [
        'name',
        'reference',
        'description',
        'product_type',
        'price',
        'price_tiers',
        'stock',
        'image',
        'additional_image',
        'status',
        'sold_count',
        'user_id',
        'category_id',
    ];

    /**
     * =========================
     * Casts
     * =========================
     */
    protected $casts = [
        'price' => 'decimal:2',
        'price_tiers' => 'json',
        'stock' => 'integer',
        'sold_count' => 'integer',
    ];

    /**
     * =========================
     * Appended Attributes
     * =========================
     */
    protected $appends = [
        'final_price',
        'stock_status',
        'main_image_url',
        'price_tiers_array',
    ];

    /**
     * =========================
     * Model Boot
     * =========================
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->reference)) {
                $product->reference = 'PROD-' . strtoupper(Str::random(8));
            }

            // CHANGED: 'restock' instead of 'onstock'
            if ($product->product_type === 'restock' && empty($product->price_tiers)) {
                $product->price_tiers = [
                    ['price' => $product->price, 'stock' => $product->stock ?? 10],
                ];
            }
        });

        static::updating(function ($product) {
            // CHANGED: 'restock' instead of 'onstock'
            if ($product->product_type === 'restock') {
                if ($product->stock <= 0) {
                    $product->status = 'out_of_stock';
                } elseif ($product->status === 'out_of_stock' && $product->stock > 0) {
                    $product->status = 'active';
                }
            }
        });
    }

    /**
     * =========================
     * Relationships
     * =========================
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function tags()
    {
        return $this->belongsToMany(
            Tag::class,
            'product_tag',
            'product_id',
            'tag_id',
            'product_id',
            'tag_id'
        )->withTimestamps();
    }

    /**
     * =========================
     * Scopes
     * =========================
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('stock', '<=', 0);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('product_type', $type);
    }

    /**
     * =========================
     * Accessors
     * =========================
     */
    public function getFinalPriceAttribute()
    {
        return $this->price;
    }

    public function getStockStatusAttribute()
    {
        return $this->stock > 0 ? 'in_stock' : 'out_of_stock';
    }

    public function getMainImageUrlAttribute()
    {
        if (!$this->image) {
            return asset('images/default-product.png');
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return asset('storage/' . $this->image);
    }

    public function getPriceTiersArrayAttribute()
    {
        if (is_null($this->price_tiers)) {
            return [];
        }

        return is_array($this->price_tiers)
            ? $this->price_tiers
            : json_decode($this->price_tiers, true) ?? [];
    }

    /**
     * =========================
     * Business Logic
     * =========================
     */
    public function getPriceForQuantity($quantity)
    {
        // CHANGED: 'restock' instead of 'onstock'
        if ($this->product_type !== 'restock' || empty($this->price_tiers_array)) {
            return $this->price;
        }

        $priceTiers = $this->price_tiers_array;

        // Sort by stock/quantity
        usort($priceTiers, function ($a, $b) {
            return ($a['stock'] ?? 0) <=> ($b['stock'] ?? 0);
        });

        foreach ($priceTiers as $tier) {
            if ($quantity >= ($tier['stock'] ?? 0)) {
                return $tier['price'] ?? $this->price;
            }
        }

        return $this->price;
    }

    public function isAvailable($quantity = 1)
    {
        // Digital products are always available
        if ($this->product_type === 'digital') {
            return true;
        }

        // One-time purchase (ontime) check stock
        if ($this->product_type === 'ontime') {
            return $this->stock >= $quantity;
        }

        // Restockable products check stock
        if ($this->product_type === 'restock') {
            return $this->stock >= $quantity;
        }

        // Subscription and service products have different logic
        return true;
    }

    public function updateStock($quantity, $type = 'sale')
    {
        // Only update stock for specific product types
        $stockTypes = ['restock', 'ontime', 'digital'];

        if (!in_array($this->product_type, $stockTypes)) {
            return true;
        }

        if (in_array($type, ['sale', 'deduct'])) {
            $this->decrement('stock', $quantity);
            $this->increment('sold_count', $quantity);
        }

        if (in_array($type, ['restock', 'add'])) {
            $this->increment('stock', $quantity);
        }

        // Update status if out of stock
        if ($this->stock <= 0 && $this->product_type !== 'digital') {
            $this->status = 'out_of_stock';
        } elseif ($this->stock > 0 && $this->status === 'out_of_stock') {
            $this->status = 'active';
        }

        return $this->save();
    }

    /**
     * =========================
     * Labels
     * =========================
     */
    public function getProductTypeLabelAttribute()
    {
        $labels = [
            'restock' => 'Restockable',
            'ontime' => 'One-Time Purchase',
            'subscription' => 'Subscription',
            'digital' => 'Digital Product',
            'service' => 'Service',
        ];

        return $labels[$this->product_type] ?? ucfirst($this->product_type);
    }

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'active' => 'Active',
            'inactive' => 'Inactive',
            'out_of_stock' => 'Out of Stock',
            'draft' => 'Draft',
            default => ucfirst($this->status),
        };
    }

    /**
     * =========================
     * New: Check if product uses price tiers
     * =========================
     */
    public function usesPriceTiers()
    {
        return $this->product_type === 'restock' && !empty($this->price_tiers_array);
    }
}
