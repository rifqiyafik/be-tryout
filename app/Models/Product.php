<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'discount_price',
        'duration_days',
        'is_active',
    ];

    public function tests()
    {
        return $this->belongsToMany(Test::class, 'product_tests', 'product_id', 'test_id');
    }
}
