@extends('layouts.app')

@section('content')
<main class="category-page">
    @if (session('message'))
    <div class="todo-page__alert todo-page__alert--success" role="alert">
        {{ session('message') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="todo-page__alert todo-page__alert--error" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form class="todo-page__create-form category-page__create-form" action="{{ route('category.store') }}" method="post">
        @csrf
        <input class="todo-page__input" type="text" name="name" value="{{ old('name') }}" />
        <button class="todo-page__create-button" type="submit">作成</button>
    </form>

    <section class="category-page__list-section">
        <h2 class="category-page__title">Category</h2>
        <table class="category-table">
            <tbody>
                @forelse ($categories as $category)
                <tr class="category-table__row">
                    <td class="category-table__cell category-table__cell--name">
                        <form id="category-update-{{ $category->id }}" action="{{ route('category.update', $category->id) }}" method="post">
                            @csrf
                            @method('PATCH')
                            <input class="category-table__input" type="text" name="name" value="{{ $category->name }}" />
                        </form>
                    </td>
                    <td class="category-table__cell category-table__cell--action">
                        <button class="category-table__update-button" type="submit" form="category-update-{{ $category->id }}">更新</button>
                    </td>
                    <td class="category-table__cell category-table__cell--action">
                        <form action="{{ route('category.destroy', $category->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="category-table__delete-button" type="submit">削除</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr class="category-table__row">
                    <td class="category-table__cell category-table__cell--name" colspan="3">
                        <input class="category-table__input" type="text" value="カテゴリがありません" readonly />
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</main>
@endsection