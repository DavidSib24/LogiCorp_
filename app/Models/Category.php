<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    public function index()
{
    $products = Product::with('category')
        ->orderBy('id')
        ->get();

    $categories = Category::orderBy('name')->get();

    return view('products.index',
        compact(
            'products',
            'categories'
        )
    );
}
}