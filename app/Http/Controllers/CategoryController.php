<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Rodyti visas kategorijas
    public function index()
    {
                $this->authorizeAdmin();
        $categories = Category::all();
        return view('categories.index', compact('categories'));

    }

    // Rodyti naujos kategorijos kūrimo formą
    public function create()
    {
        $this->authorizeAdmin();
        return view('categories.create');

    }

    // Saugoti naują kategoriją
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create($request->only('name'));

        return redirect()->route('categories.index')->with('success', 'Category created.');

    }

    // Rodyti norimos kategorijos redagavimo formą
    public function edit(Category $category)
    {
        $this->authorizeAdmin();
        return view('categories.edit', compact('category'));

    }

    // Atnaujinti norimą kategoriją
    public function update(Request $request, Category $category)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update($request->only('name'));

        return redirect()->route('categories.index')->with('success', 'Category updated.');

    }

    // Ištrinti norimą kategoriją
    public function destroy(Category $category)
    {
        $this->authorizeAdmin();
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted.');

    }

     private function authorizeAdmin()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
    }


}
