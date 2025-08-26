<?php // Code within app\Helpers\Helper.php
namespace App\Helpers;

use App\Models\Brand;
use App\Models\BucketList;
use App\Models\Category;

class UtilsHelper
{
    public static function getUniqueCode($name, $id)
    {
        $nameParts = explode(' ', $name);
        $initials = '';
        foreach ($nameParts as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }
        $uniqueCode = $initials . '-' . $id;
        return $uniqueCode;
    }
    public static function generateSKU($product, $category, $brand, $uniqueId)
    {
        $categoryName = Category::where('id', $category)->first();
        $brandName = Brand::where('id', $brand)->first();
        return strtoupper(substr($product, 0, 3)) . '-' .
            strtoupper(substr($categoryName->category_name, 0, 3)) . '-' .
            strtoupper(substr($brandName->brand_name, 0, 3)) . '' .
            str_pad($uniqueId, 3, '0', STR_PAD_LEFT);
    }
}
