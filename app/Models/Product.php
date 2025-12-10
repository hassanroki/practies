<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $fillable = [
        'product_name',
        'price',
        'quantity',
        'stock'
    ];

    // Accessors
    public function getLowerCaseNameAttribute()
    {
        return strtolower($this->product_name);
    }

    // Mutators
    public function setProductNameAttribute($value)
    {
        $this->attributes['product_name'] = strtoupper($value);
    }
}
