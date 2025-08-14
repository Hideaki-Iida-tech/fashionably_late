@extends('layouts.app')
@section('css')
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection
@section('link')
<div class="login-button">
    <a href="/login">login</a>
</div>
@endsection
@section('content')
<div class="register__content">
    <div class="register__header">
        <h2>
            Register
        </h2>
    </div>
    <div class="register__form">
        <form class="register__form--inner" action="/register" method="post">
            @csrf
            <div class="form__group">
                <div class="form__group-title">
                    <span class="form__label--item">
                        お名前
                    </span>
                </div>
                <div class="form__group-content">
                    <div class="form__input--text">
                        <input type="text" name="name" value="{{ old('name') }}" class="input" placeholder="例：山田　太郎" />
                    </div>
                    <div class="form__error">

                    </div>
                </div>
            </div>
            <div class="form__group">
                <div class="form__group-title">
                    <span class="form__label--item">
                        メールアドレス
                    </span>
                </div>
                <div class="form__group-content">
                    <div class="form__input--text">
                        <input type="email" name="email" value="{{ old('email') }}" class="input" placeholder="例：test@example.com" />
                    </div>
                    <div class="form__error">

                    </div>
                </div>
            </div>
            <div class="form__group">
                <div class="form__group-title">
                    <span class="form__label--item">
                        パスワード
                    </span>
                </div>
                <div class="form__group-content">
                    <div class="form__input--text">
                        <input type="password" name="password" class="input" placeholder="例：coachtech1106" />
                    </div>
                    <div class="form__error">

                    </div>
                </div>
            </div>
            <div class="form__button">
                <button class="form__button-submit">
                    登録
                </button>
            </div>
        </form>
    </div>
</div>
@endsection