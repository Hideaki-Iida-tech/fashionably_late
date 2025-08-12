@extends('layouts.app')
@section('css')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection
@section('link')
<div class="login-button">
    <a href="/login">login</a>
</div>
@endsection
@section('content')
<div class="admin__content">
    <div class="admin__header">
        <h2>
            Admin
        </h2>
    </div>
    <div class="admin__menu--upper">
        <form action="" class="search-form">
            <input type="text" class="name-address" name="name-address" placeholder="名前やメールアドレスを入力してください" />
            <select name="" class="sex" name="sex">
                <option value="0" selected>性別</option>
                <option value="1">男性</option>
                <option value="2">女性</option>
                <option value="3">その他</option>
            </select>
            <select name="categories" class="categories">
                <option value="0" selected>お問い合わせの種類</option>
                {{-- シーダーファイルで
                1. 商品のお届けについて 
                2. 商品の交換について
                3. 商品トラブル
                4. ショップへのお問い合わせ
                5. その他--}}
            </select>
            <input type="date" name="date" class="date" />
            <button class="form__button-search" type="submit">検索</button>
            <button class="form__button-reset" type="submit">リセット</button>
        </form>
    </div>
    <div class="admin__menu--lower">
        <form class="form__export" action="">
            <button class="form__button-export" type="submit">エクスポート</button>
        </form>
        {{--ここにページネーションを挿入--}}
    </div>
    <div class="search-result">
        <table class="search-result__table">
            <tr class="search-result__header">
                <th>お名前</th>
                <th>性別</th>
                <th>メールアドレス</th>
                <th>お問い合わせの種類</th>
                <th></th>
            </tr>
            {{--@foreach()--}}
            <tr class="search-result__content">
                <form class="form-history">
                    <td>山田　太郎</td>
                    <td>男性</td>
                    <td>test@example.com</td>
                    <td>商品の交換について</td>
                    <td class="button-cell"><button class="form__button-detail">詳細</button></td>
                </form>
            </tr>
            {{--@endforeach--}}
        </table>
    </div>
</div>
@endsection