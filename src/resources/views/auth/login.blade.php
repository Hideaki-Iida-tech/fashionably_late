@extends('layouts.app')
@section('css')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection
@section('link')
<div class="register-button">
    <a href="/register">register</a>
</div>
@endsection
@section('content')
<div class="login__content">
    <div class="login__header">
        <h2>
            Login
        </h2>
    </div>
    <div class="login__form">
        <form class="login__form--inner" action="/login" method="post">
            @csrf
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
                    @if ($errors->has('email'))
                    <div class="form__error">
                        <ul>
                            @foreach($errors->get('email') as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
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
                        <input type="password" name="password" class="input" placeholder="coachtech1106" />
                    </div>
                    @if ($errors->has('password'))
                    <div class="form__error">
                        <ul>
                            @foreach($errors->get('password') as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
            </div>
            <div class="form__button">
                <button class="form__button-submit">
                    ログイン
                </button>
            </div>
        </form>
    </div>
</div>
@endsection