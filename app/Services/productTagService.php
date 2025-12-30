<?php

namespace App\Services;

use App\Models\ProductTag;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ProductTagService
{
    /**
     * Assign a tag to a product (creates or returns existing).
     *
     * @param  array  $data ['product_id','tag_id','product_type']
     * @return ProductTag
     */
    public function assignTag(array $data): ProductTag
    {
        return ProductTag::firstOrCreate(
            [
                'product_id' => $data['product_id'],
                'tag_id'     => $data['tag_id'],
                'product_type' => $data['product_type'],
            ],
            // if you want to add defaults, put them here
            []
        );
    }

    /**
     * Remove tag assignments by attributes (any combination).
     *
     * @param  array  $filters
     * @return int  number of deleted records
     */
    public function removeByAttributes(array $filters): int
    {
        $query = ProductTag::query();

        if (!empty($filters['product_id'])) {
            $query->where('product_id', $filters['product_id']);
        }

        if (!empty($filters['tag_id'])) {
            $query->where('tag_id', $filters['tag_id']);
        }

        if (!empty($filters['product_type'])) {
            $query->where('product_type', $filters['product_type']);
        }

        return $query->delete();
    }
}
