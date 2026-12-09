<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('materials')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(CategoryRequest $request)
    {
        Category::create(['name' => $request->validated('name'), 'icon' => $request->validated('icon') ?: 'bi-journal-text']);

        return back()->with('success', 'Санат қосылды.');
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update(['name' => $request->validated('name'), 'icon' => $request->validated('icon') ?: 'bi-journal-text']);

        return back()->with('success', 'Санат жаңартылды.');
    }

    public function destroy(Category $category)
    {
        if ($category->materials()->exists()) {
            return back()->with('error', 'Санатта материалдар бар, оны жоюға болмайды.');
        }
        $category->delete();

        return back()->with('success', 'Санат жойылды.');
    }
}
