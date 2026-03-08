@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ mix('css/auth/register.css') }}">
@endsection

@section('content')
<div class="register-form__content">
    <div class="register-form__heading">
        <h2>会員登録</h2>
    </div>
    <form class="form" action="/register" method="post">
        @csrf
        <div class="form__group">
            <div class="form__group-title">お名前</div>
            <div class="form__input--text">
                <input type="text" name="name" value="{{ old('name') }}" />
            </div>
            <div class="form__error">
                @error('name')
                {{ $message }}
                @enderror
            </div>
        </div>
        <div class="form__group">
            <div class="form__group-title">メールアドレス</div>
            <div class="form__input--text">
                <input type="email" name="email" value="{{ old('email') }}" />
            </div>
            <div class="form__error">
                @error('email')
                {{ $message }}
                @enderror
            </div>
        </div>
        <div class="form__group">
            <div class="form__group-title">パスワード</div>
            <div class="form__input--text">
                <input type="password" name="password" />
            </div>
            <div class="form__error">
                @error('password')
                {{ $message }}
                @enderror
            </div>
        </div>
        <div class="form__group">
            <div class="form__group-title">確認用パスワード</div>
            <div class="form__input--text">
                <input type="password" name="password_confirmation" />
            </div>
        </div>
        <div class="form__button">
            <button class="form__button-submit" type="submit">登録</button>
        </div>
    </form>
    <div class="login__link">
        <a class="login__button-submit" href="/login">ログインの方はこちら</a>
    </div>
</div>
@endsection