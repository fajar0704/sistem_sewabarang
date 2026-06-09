<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::paginate(10);
        return view('admin.category.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.category.create' );
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string'

        ]);

        $category = New Category;

        $category->name = $request->name;
        $category->slug = Str::of($request->name)->slug('-');
        $category->save();

        return redirect()->route('admin.category')->with('success', 'Add Category Success');
    }

    public function edit($slug)
    {
        $category = Category::where('slug', $slug)->first();
        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->name = $request->name;
        $category->slug = Str::of($request->name)->slug('-');
        $category->update();

        return redirect()->route('admin.category')->with('success', 'Update Category Success');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.category')->with('success', 'Delete Category Success');
    }
}
