<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Todo App')</title>
    <!-- CSS -->
    <link rel="stylesheet" href="{{ mix('css/main.css') }}">
    @stack('styles')
</head>

<body>
    <header class="todo-page__header">
        <a href="{{ route('todo.index') }}" class="todo-page__logo" style="text-decoration: none;">
            Todo
        </a>
        <nav class="todo-page__nav">
            <a href="{{ route('category.index') }}" class="todo-page__nav-link">カテゴリ一覧</a>
        </nav>
    </header>
    <main>
        @yield('content')
    </main>


</body>

</html>