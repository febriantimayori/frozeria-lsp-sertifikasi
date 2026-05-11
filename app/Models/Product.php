<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int|null $category_id
 * @property string|null $image
 * @property string $name
 * @property string $unit
 * @property int $stock
 * @property int $minimum_stock
 * @property string $selling_price
 * @property string $purchase_price
 * @property string|null $weight_size
 * @property string|null $storage_location
 * @property string|null $description
 */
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