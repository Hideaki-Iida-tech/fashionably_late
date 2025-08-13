@extends('layouts.app')
@section('css')
<link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
@endsection
@section('link')
@endsection
@section('content')
<div class="confirm__content">
    <div class="confirm__header">
        <h2>
            Confirm
        </h2>
    </div>
    <div class="confirm__table">
        <form action="">
            <table class="confirm-table__inner">
                <tr>
                    <th>
                        <p>お名前</p>
                    </th>
                    <td>
                        <p class="name">山田　太郎</p>
                    </td>
                </tr>
                <tr>
                    <th>
                        <p>性別</p>
                    </th>
                    <td>
                        <p class="gender">男性</p>
                    </td>
                </tr>
                <tr>
                    <th>
                        <p>メールアドレス</p>
                    </th>
                    <td>
                        <p class="email">test@example.com</p>
                    </td>
                </tr>
                <tr>
                    <th>
                        <p>電話番号</p>
                    </th>
                    <td>
                        <p class="tel">08012345678</p>
                    </td>
                </tr>
                <tr>
                    <th>
                        <p>住所</p>
                    </th>
                    <td>
                        <p class="address">東京都渋谷区千駄ヶ谷1-2-3</p>
                    </td>
                </tr>
                <tr>
                    <th>
                        <p>建物名</p>
                    </th>
                    <td>
                        <p class="building">千駄ヶ谷マンション101</p>
                    </td>
                </tr>
                <tr>
                    <th>
                        <p>お問い合わせの種類</p>
                    </th>
                    <td>
                        <p class="category">商品の交換について</p>
                    </td>
                </tr>
                <tr>
                    <th>
                        <p>お問い合わせ内容</p>
                    </th>
                    <td>
                        <p class="detail">届いた商品が注文したものではありませんでした。<br />商品の取り換えをお願いします。</p>
                    </td>
                </tr>
            </table>
            <div class="form__button-row"><button type="submit" class="form__button-submit">送信</button>　　　<a class="modify" href="">修正</a></div>
        </form>
    </div>
</div>
@endsection