<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'brand_name',
        'brand_image',
        'description',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'created_by',
    ];
}
