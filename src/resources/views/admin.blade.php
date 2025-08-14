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
            <input type="text" class="name-email" name="name-email" placeholder="名前やメールアドレスを入力してください" />
            <select class="gender" name="gender">
                <option value="0" selected>性別</option>
                <option value="1">男性</option>
                <option value="2">女性</option>
                <option value="3">その他</option>
            </select>
            <select name="category_id" class="category_id">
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
                    <td class="button-cell"><button id="openModal" class="form__button-detail" type="button" data-id="{{--DBからidを取得--}}">詳細</button></td>
                </form>
            </tr>

        </table>
    </div>
    <div class="logout">
        <form action="/logout" method="post">
            @csrf
            <button>ログアウト</button>
        </form>
    </div>
</div>
<dialog id="detailModal">
    <form method="dialog">
        <div class="modal__header">
            <button type="button" id="closeModal" class="modal__close" aria-label="閉じる">×</button>
        </div>

    </form>
    <div class="modal__table">
        <table class="modal__table-inner">
            <tr>
                <th>住所</th>
                <td>山田　太郎</td>
            </tr>
            <tr>
                <th>性別</th>
                <td>男性</td>
            </tr>
            <tr>
                <th>メールアドレス</th>
                <td>test@example.com</td>
            </tr>
            <tr>
                <th>電話番号</th>
                <td>08012345678</td>
            </tr>
            <tr>
                <th>住所</th>
                <td></td>
            </tr>
            <tr>
                <th>建物名</th>
                <td>東京都渋谷区千駄ヶ谷1-2-3</td>
            </tr>
            <tr>
                <th>お問い合わせの種類</th>
                <td>商品の交換について</td>
            </tr>
            <tr>
                <th>お問い合わせ内容</th>
                <td>届いた商品が注文した商品ではありませんでした。商品の交換をお願いします。</td>
            </tr>
        </table>
    </div>

    <div class="modal__button-row">
        <form action="">
            <input type="hidden" name="item_id" value="" form="mainForm" />

            <button type="submit" class="modal__button-delete" id="delete">削除</button>
        </form>
    </div>
    <div>
        JavaScriptでのidの取得のコーディングができず、実装できませんでした。
    </div>
</dialog>

<script>
    const modal = document.getElementById('detailModal');
    document.getElementById('openModal').addEventListener('click', () => modal.showModal());
    document.getElementById('closeModal').addEventListener('click', () => {
        modal.close(); // 必要なら modal.close('ok') などで returnValue セット可
    });
</script>
@endsection