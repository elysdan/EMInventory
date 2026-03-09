<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    public function create(Category $category)
    {
        return view('sub-categories.form', compact('category'));
    }

    public function store(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->subCategories()->create($validated);

        return redirect()->route('categories.show', $category)
            ->with('success', 'Sub-categoría creada exitosamente.');
    }

    public function edit(Category $category, SubCategory $sub_category)
    {
        return view('sub-categories.form', [
            'category'    => $category,
            'subCategory' => $sub_category,
        ]);
    }

    public function update(Request $request, Category $category, SubCategory $sub_category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $sub_category->update($validated);

        return redirect()->route('categories.show', $category)
            ->with('success', 'Sub-categoría actualizada exitosamente.');
    }

    public function destroy(Category $category, SubCategory $sub_category)
    {
        $sub_category->delete();

        return redirect()->route('categories.show', $category)
            ->with('success', 'Sub-categoría eliminada exitosamente.');
    }
}
