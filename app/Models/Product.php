<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'image',
        'name',
        'unit',
        'stock',
        'minimum_stock',
        'selling_price',
        'purchase_price',
        'weight_size',
        'storage_location',
        'description',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}