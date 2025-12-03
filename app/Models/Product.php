<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = ['product_name', 'price_product', 'category_id', 'img_url', 'description'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
