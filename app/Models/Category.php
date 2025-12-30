<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';

    // Primary key
    protected $primaryKey = 'category_id';

    public $incrementing = true;
    protected $keyType = 'int';

    // ✅ ONLY fields that exist in DB
    protected $fillable = [
        'name',
        'description',
    ];
}
