<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{
    /**
     * Create a new class instance.
     */
    public static function store(array $data): Product
    {
        return Product::create($data);
    }
    public static function update(Product $product, array $data): Product
    {
        $product->update($data);
        //fresh для того если в продукте будут менять всякие релейшены и ларавель обновит сам 
        return $product->fresh();
    }
}
