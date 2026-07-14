<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class MongoProduct extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'products';
    protected $fillable = ['category_name', 'title', 'sku', 'price', 'description', 'attributes', 'reviews'];

    protected $casts = [
        'attributes' => 'array',
        'reviews' => 'array',
        'price' => 'float',
    ];
}
