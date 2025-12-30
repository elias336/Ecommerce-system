<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    // Specify the primary key
    protected $primaryKey = 'tag_id';

    // Allow mass assignment only for name and description
    protected $fillable = [
        'name',
        'description',
    ];
}
