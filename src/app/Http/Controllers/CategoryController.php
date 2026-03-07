<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    // カテゴリ一覧を表示
    public function index(): View
    {
        // カテゴリ一覧を取得し降順で表示
        $categories = Category::orderBy('id', 'desc')->get();
        return view('category.create', compact('categories'));
    }

    // カテゴリを新規作成
    public function store(CategoryRequest $request): RedirectResponse
    {
        $category = $request->only(['name']);
        Category::create($category);

        return redirect()->route('category.create')->with('message', 'カテゴリを作成しました。');
    }

    // カテゴリを更新
    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $validated = $request->validated();

        $category->update($validated);

        return redirect()->route('category.create')->with('message', 'カテゴリを更新しました。');
    }

    // カテゴリを削除
    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('category.create')->with('message', 'カテゴリを削除しました。');
    }
}
