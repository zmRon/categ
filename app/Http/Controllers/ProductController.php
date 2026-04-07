<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        $categories = Category::all();
        return view('products.index', ['items' => $products, 'categories' => $categories]);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name123' => 'required|string|max:255',
            'price123' => 'required|numeric',
            'category123' => 'required|exists:categories,id',
        ]);

        Product::create([
            'name' => $validated['name123'],
            'price' => $validated['price123'],
            'category_id' => $validated['category123'],
        ]);

        return redirect('/products');
    }

    public function edit($id) {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('products.edit', ['item' => $product, 'categories' => $categories]);
    }

    public function update(Request $request, $id) {
        $validated = $request->validate([
            'name123' => 'required|string|max:255',
            'price123' => 'required|numeric',
            'category123' => 'required|exists:categories,id',
        ]);

        $product = Product::findOrFail($id);

        $product->update([
            'name'=> $validated['name123'],
            'price'=> $validated['price123'],
            'category_id' => $validated['category123'],
        ]);

        return redirect('/products');
    }

    public function destroy($id) {
        $product = Product::findOrFail($id);
        
        $product->delete();

        return redirect('/products');

    }

}