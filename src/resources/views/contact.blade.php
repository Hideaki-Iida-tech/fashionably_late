@extends('layouts.app')
@section('css')
<link rel="stylesheet" href="{{ asset('css/contact.css') }}">
@endsection
@section('link')
@endsection
@section('content')
<div class="contact__content">
    <div class="contact__header">
        <h2>
            Contact
        </h2>
    </div>
    <div class="contact__table">
        <table class="contact-table__inner">
            <tr>
                <th>お名前</th>
            </tr>
            <tr>
                <th>性別</th>
            </tr>
            <tr>
                <th>メールアドレス</th>
            </tr>
            <tr>
                <th>電話番号</th>
            </tr>
            <tr>
                <th>住所</th>
            </tr>
            <tr>
                <th>建物名</th>
            </tr>
            <tr>
                <th>お問い合わせの種類</th>
            </tr>
            <tr>
                <th>お問い合わせ内容</th>
            </tr>
            <tr>
                <th colspan="2"><button type="submit" class="form__button-confirm">確認画面</button></th>
            </tr>
        </table>
    </div>
</div>
@endsection