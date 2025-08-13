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
        <form action="">
            <table class="contact-table__inner">
                <tr>
                    <th>お名前 <span class="required">※</span></th>
                    <td><input type="text" name="last_name" class="last_name" placeholder="例：山田" /><input type="text" name="first_name" class="first_name" placeholder="例：太郎" /></td>
                </tr>
                <tr>
                    <th>性別 <span class="required">※</span></th>
                    <td>
                        <label class="gender__label">
                            <input type="radio" name="gender" value="1" checked />
                            男性
                        </label>
                        <label class="gender__label">
                            <input type="radio" name="gender" value="2" />
                            女性
                        </label>
                        <label class="gender__label">
                            <input type="radio" name="gender" value="3" />
                            その他
                        </label>
                    </td>
                </tr>
                <tr>
                    <th>メールアドレス <span class="required">※</span></th>
                    <td><input type="email" name="email" class="email" placeholder="例：test@exeample.com" /></td>
                </tr>
                <tr>
                    <th>電話番号 <span class="required">※</span></th>
                    <td><input type="tel" name="tel1" class="tel" placeholder="080" />　-　<input type="tel" name="tel2" class="tel" placeholder="1234" />　-　<input type="tel" name="tel3" class="tel" placeholder="5678" /></td>
                </tr>
                <tr>
                    <th>住所 <span class="required">※</span></th>
                    <td><input type="text" name="address" class="address" placeholder="例：東京都渋谷区千駄ヶ谷1-2-3" /></td>
                </tr>
                <tr>
                    <th>建物名</th>
                    <td><input type="text" name="building" class="building" placeholder="例：千駄ヶ谷マンション101" /></td>
                </tr>
                <tr>
                    <th>お問い合わせの種類 <span class="required">※</span></th>
                    <td><select name="category_id" class="category_id">
                            {{--カテゴリを追加するコード--}}
                            <option value="">選択してください</option>
                        </select></td>
                </tr>
                <tr>
                    <th>お問い合わせ内容 <span class="required">※</span></th>
                    <td><textarea name="detail" class="detail" placeholder="お問い合わせ内容をご記載ください"></textarea></td>
                </tr>
                <tr>
                    <td colspan="2" class="form__button-row"><button type="submit" class="form__button-confirm">確認画面</button></td>
                </tr>
            </table>
        </form>
    </div>
</div>
@endsection