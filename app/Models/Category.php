<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
        'status'
    ];

    protected $casts = [
        'name' => 'array',
        'description' => 'array',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
 
}