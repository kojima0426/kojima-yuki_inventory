<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('id', 'asc')->withCount('items')->get();
        return view('categories.index', ['categories' => $categories]);
    }

    public function destroy(Category $category)
    {

        if ($category->items()->exists()) {
            return redirect()->route('categories.index')->with('error', 'このカテゴリを使っている商品があるため削除できません。');
        }
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'カテゴリが削除されました。');
    }

    public function create()
    {
        return view('categories.form', ['category' => null]);
    }

    public function edit(Category $category)
    {
        return view('categories.form', ['category' => $category]);
    }

    public function store(StoreCategoryRequest $request)
    {
        $categoryAttributes = $request->validated();
        Category::create($categoryAttributes);

        return redirect()->route('categories.index')->with('success', 'カテゴリが登録されました。');

    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $categoryAttributes = $request->validated();
        $category->update($categoryAttributes);

        return redirect()->route('categories.index')->with('success', 'カテゴリが編集されました。');
    }

}
