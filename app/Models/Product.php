<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
      use SoftDeletes;
    protected $fillable = [

        'name',
        'description',
        'sku',
        'price',
        'discount',
        'final_price',
        'cost_price',
        'quantity',
        'low_stock_quantity',
        'status',
        'category_id',
        'supplier_id'

    ];
    protected $casts = [
    'name' => 'array',
    'description' => 'array',
];
    public function category()
{
    return $this->belongsTo(Category::class);
}


public function supplier()
{
    return $this->belongsTo(Supplier::class);
}


}