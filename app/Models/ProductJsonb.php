<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductJsonb extends Model
{
    protected $connection = 'pgsql';
    protected $table = 'products_jsonb';
    protected $fillable = ['category_name', 'title', 'sku', 'price', 'description', 'data'];

    protected $casts = [
        'data' => 'array',
    ];
}
