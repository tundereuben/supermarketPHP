<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('products')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:categories,slug'],
            'icon' => ['nullable', 'string', 'max:255'],
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully!');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('categories', 'slug')->ignore($category)],
            'icon' => ['nullable', 'string', 'max:255'],
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully!');
    }

    public function destroy(Request $request, Category $category)
    {
        $validated = $request->validate([
            'replacement_category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id'),
                Rule::notIn([$category->id]),
            ],
        ]);

        $deleted = DB::transaction(function () use ($category, $validated) {
            $category = Category::query()->lockForUpdate()->findOrFail($category->id);
            $hasProducts = $category->products()->exists();
            $replacementCategoryId = $validated['replacement_category_id'] ?? null;

            if ($hasProducts && $replacementCategoryId === null) {
                return false;
            }

            if ($hasProducts) {
                $replacementCategory = Category::query()
                    ->lockForUpdate()
                    ->findOrFail($replacementCategoryId);
                $category->products()->update(['category_id' => $replacementCategory->id]);
            }

            $category->delete();

            return true;
        });

        if (! $deleted) {
            return redirect()->route('admin.categories.index')->with(
                'error',
                'Choose another category to move this category’s products to before deleting it.'
            );
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully!');
    }
}
