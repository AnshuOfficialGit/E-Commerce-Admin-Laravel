<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rating extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'star_rating',
        'review_description',
        'product_id',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
