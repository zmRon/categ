<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', ['items' => $categories]);
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_name123' => 'required|string|max:255',
        ]);

        Category::create([
            'category_name' => $request->category_name123,
        ]);

        return redirect('/categories');
    }

    public function show($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.show', ['item' => $category]);
    }

    public function edit($id)
    { 
    $category = Category::findOrFail($id);
    return view('categories.edit', ['item' => $category]);
    
}

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_name123' => 'required|string|max:255',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'category_name' => $request->category_name123,
        ]);

        return redirect('/categories');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect('/categories');
    }
}