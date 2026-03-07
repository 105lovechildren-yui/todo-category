@extends('layouts.app')

@section('content')
<div class="todo-page">
    @if (session('message'))
    <div class="todo-page__alert todo-page__alert--success" role="alert">
        {{ session('message') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="todo-page__alert todo-page__alert--error" role="alert">
        {{ $errors->first() }}
    </div>
    @endif

    <section class="todo-page__create-section">
        <h2 class="todo-page__create-title">新規作成</h2>
        <form class="todo-page__create-form" action="{{ route('todo.store') }}" method="post">
            @csrf
            <input class="todo-page__input" type="text" name="content" value="{{ old('content') }}" />
            <select class="todo-page__category-select" name="category_id">
                <option value="">カテゴリ</option>
                @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>
            <button class="todo-page__create-button" type="submit">作成</button>
        </form>
    </section>

    <section class="todo-page__search-section">
        <h2 class="todo-page__search-title">Todo検索</h2>
        <form class="todo-page__create-form" action="{{ route('todo.search') }}" method="get">
            <input class="todo-page__input" type="text" name="keyword" value="{{ request('keyword') }}" />
            <button class="todo-page__search-button" type="submit">検索</button>
        </form>
    </section>

    <section class="todo-page__list-section">
        <table class="todo-table">
            <thead>
                <tr class="todo-table__head-row">
                    <th class="todo-table__head-cell todo-table__head-cell--todo">Todo</th>
                    <th class="todo-table__head-cell todo-table__head-cell--category">カテゴリ</th>
                    <th class="todo-table__head-cell" colspan="2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($todos as $todo)
                <tr class="todo-table__row">
                    <td class="todo-table__cell todo-table__cell--input">
                        <form id="todo-update-{{ $todo->id }}" action="{{ route('todo.update', $todo->id) }}" method="post">
                            @csrf
                            @method('PATCH')
                            <input class="todo-table__edit-input" type="text" name="content" value="{{ $todo->content }}" />
                        </form>
                    </td>
                    <td class="todo-table__cell todo-table__cell--category">{{ optional($todo->category)->name ?? '-' }}</td>
                    <td class="todo-table__cell todo-table__cell--action">
                        <button class="todo-table__update-button" type="submit" form="todo-update-{{ $todo->id }}">更新</button>
                    </td>
                    <td class="todo-table__cell todo-table__cell--action">
                        <form action="{{ route('todo.destroy', $todo->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="todo-table__delete-button" type="submit">削除</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr class="todo-table__row">
                    <td class="todo-table__cell todo-table__cell--input" colspan="4">
                        <input class="todo-table__edit-input" type="text" value="Todoがありません" readonly />
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>
@endsection