<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')
            ->orderBy('id')
            ->get();

        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'sku' => 'required|unique:products',
        'category_id' => 'required',
        'stock' => 'required|numeric',
        'price' => 'required|numeric',
    ]);

    $product = Product::create([
        'name' => $request->name,
        'sku' => $request->sku,
        'category_id' => $request->category_id,
        'stock' => $request->stock,
        'price' => $request->price,
    ]);

    return response()->json([
        'status' => true,
        'product' => $product
    ]);
}

    public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'sku' => 'required|unique:products,sku,' . $id,
        'category_id' => 'required',
        'stock' => 'required|numeric',
        'price' => 'required|numeric',
    ]);

    $product->update([
        'name' => $request->name,
        'sku' => $request->sku,
        'category_id' => $request->category_id,
        'stock' => $request->stock,
        'price' => $request->price,
    ]);

    dd($product);

    return response()->json([
        'status' => true,
        'product' => $product
    ]);
}

    public function destroy($id)
    {
    Product::destroy($id);

    return response()->json([
        'status' => true
    ]);
}   

public function show($id)
{
    return Product::findOrFail($id);
}



}
