<?php

namespace App\Http\Controllers;

use App\Http\Requests\TodoRequest;
use App\Models\Category;
use App\Models\Todo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TodoController extends Controller
{
    // Todo一覧を表示
    public function index(): View
    {
        $todos = Todo::with('category')->orderBy('id', 'desc')->get();
        $categories = Category::orderBy('id', 'desc')->get();

        return view('todo.index', compact('todos', 'categories'));
    }

    // Todoを検索
    public function search(Request $request): View
    {
        $query = Todo::with('category')->orderBy('id', 'desc');

        if ($request->filled('keyword')) {
            $query->where('content', 'like', '%' . $request->keyword . '%');
        }

        $todos = $query->get();
        $categories = Category::orderBy('id', 'desc')->get();

        return view('todo.index', compact('todos', 'categories'));
    }

    // Todoを新規作成
    public function store(TodoRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Todo::create($validated);

        return redirect()->route('todo.index')->with('message', 'Todoを作成しました。');
    }

    // Todoを更新
    public function update(TodoRequest $request, Todo $todo): RedirectResponse
    {
        $validated = $request->validated();

        $todo->update($validated);

        return redirect()->route('todo.index')->with('message', 'Todoを更新しました。');
    }

    // Todoを削除
    public function destroy(Todo $todo): RedirectResponse
    {
        $todo->delete();

        return redirect()->route('todo.index')->with('message', 'Todoを削除しました。');
    }
}
