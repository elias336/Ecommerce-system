<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductTag extends Model
{
    protected $table = 'product_tag';

    protected $fillable = [
        'product_id',
        'tag_id',
        'product_type',
    ];

    // relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function tag()
    {
        return $this->belongsTo(Tag::class);
    }

    // scopes
    public function scopeForProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeForTag($query, $tagId)
    {
        return $query->where('tag_id', $tagId);
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('product_type', $type);
    }
}
