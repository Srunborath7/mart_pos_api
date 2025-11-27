<?php

namespace App\Traits;

use App\Models\ProductDetail;
use Illuminate\Support\Str;

trait HashSkuTrait
{
    protected static function bootHashSkuTrait()
    {
        static::creating(function ($model) {
            if (empty($model->sku)) {
                $model->sku = self::generateSKU($model);
            }
        });
    }

    protected static function generateSKU($model)
    {
        $product = $model->product;

        $brandCode    = strtoupper(substr($product->brand->name ?? 'XXX', 0, 3)); 
        $categoryCode = strtoupper(substr($product->category->name ?? 'XXX', 0, 3)); 
        $unitCode     = strtoupper(substr($model->unit ?? 'UNT', 0, 3));

        // Random 3-digit number to ensure uniqueness
        $randomNumber = rand(100, 999);

        $sku = "{$brandCode}-{$categoryCode}-{$unitCode}-{$randomNumber}";

        // Make sure SKU is unique in DB
        while (ProductDetail::where('sku', $sku)->exists()) {
            $randomNumber = rand(100, 999);
            $sku = "{$brandCode}-{$categoryCode}-{$unitCode}-{$randomNumber}";
        }

        return $sku;
    }
}
