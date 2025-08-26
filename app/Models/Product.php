<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    use \Askedio\SoftCascade\Traits\SoftCascadeTrait;
    protected $softCascade = ['product_reviews', 'product_images'];
    protected $fillable = [
        'unique_id',
        'product_sku',
        'barcode_image',
        'product_name',
        'stock_quantity',
        'price',
        'discount',
        'tax',
        'weight_type',
        'weight',
        'brand_id',
        'category_id',
        'delivery_option',
        'shipping_charges',
        'variants_type',
        'description',
        'additional_details',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    public function product_category()
    {
        return $this->hasOne(Category::class, 'id', 'category_id');
    }
    public function product_brand()
    {
        return $this->hasOne(Brand::class, 'id', 'brand_id');
    }
    public function product_reviews()
    {
        return $this->hasMany(Rating::class, 'id', 'product_id');
    }
    public function product_images()
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'id');
    }


    public function getAvgRatingAttribute()
    {
        return $this->product_reviews()->avg('star_rating');
    }
}
