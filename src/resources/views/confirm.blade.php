@extends('layouts.app')
@section('css')
<link rel="stylesheet" href="{{ asset('css/confirm.css') }}?v={{ filemtime(public_path('css/confirm.css')) }}">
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
        <form action="/confirm" method="post">
            @csrf
            <table class="confirm-table__inner">
                <tr>
                    <th>
                        <p>お名前</p>
                    </th>
                    <td>
                        <p class="name">
                            {{ $contact['last_name'] . '　' . $contact['first_name'] }}
                        </p>

                    </td>
                </tr>
                <tr>
                    <th>
                        <p>性別</p>
                    </th>
                    <td>

                        <p class="gender">
                            {{ $contact['gender_label'] }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <th>
                        <p>メールアドレス</p>
                    </th>
                    <td>
                        <p class="email">
                            {{ $contact['email'] }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <th>
                        <p>電話番号</p>
                    </th>
                    <td>
                        <p class="tel">
                            {{ $contact['tel'] }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <th>
                        <p>住所</p>
                    </th>
                    <td>
                        <p class="address">
                            {{ $contact['address'] }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <th>
                        <p>建物名</p>
                    </th>
                    <td>
                        <p class="building">
                            {{ $contact['building'] }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <th>
                        <p>お問い合わせの種類</p>
                    </th>
                    <td>
                        <p class="category">
                            {{ $contact['category_content'] }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <th>
                        <p>お問い合わせ内容</p>
                    </th>
                    <td>
                        <p class="detail">
                            {{ $contact['detail'] }}
                        </p>
                    </td>
                </tr>
            </table>
            <div class="form__button-row">
                <button type="submit" class="form__button-submit" name="action" value="store">送信</button>　　　
                <button type="submit" class="form__button-back" name="action" value="back">修正</button>

            </div>
        </form>
    </div>
</div>
@endsection