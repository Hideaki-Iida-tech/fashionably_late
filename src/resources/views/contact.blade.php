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
        <form action="/contact" method="post">
            @csrf
            <table class="contact-table__inner">
                <tr>
                    <th>お名前 <span class="required">※</span></th>
                    <td><input type="text" name="last_name" class="last_name" value="{{ old('last_name') }}" placeholder="例：山田" /><input type="text" name="first_name" class="first_name" value="{{ old('first_name') }}" placeholder="例：太郎" /></td>
                </tr>
                <tr>
                    @if ($errors->has('first_name'))
                    <td colspan="2" class="form__error">
                        <ul>
                            @foreach($errors->get('first_name') as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </td>
                    @endif
                </tr>
                <tr>

                    @if ($errors->has('last_name'))
                    <td colspan="2" class="form__error">
                        <ul>
                            @foreach($errors->get('last_name') as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </td>
                    @endif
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
                    @if ($errors->has('gender'))
                    <td colspan="2" class="form__error">
                        <ul>
                            @foreach($errors->get('gender') as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </td>
                    @endif

                </tr>
                <tr>
                    <th>メールアドレス <span class="required">※</span></th>
                    <td><input type="email" name="email" class="email" value="{{ old('email') }}" placeholder="例：test@exeample.com" /></td>
                </tr>
                <tr>
                    @if ($errors->has('email'))
                    <td colspan="2" class="form__error">
                        <ul>
                            @foreach($errors->get('email') as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </td>
                    @endif
                </tr>
                <tr>
                    <th>電話番号 <span class="required">※</span></th>
                    <td><input type="tel" name="tel1" class="tel" value="{{ old('tel1') }}" placeholder="080" />　-　<input type="tel" name="tel2" class="tel" value="{{ old('tel2') }}" placeholder="1234" />　-　<input type="tel" name="tel3" class="tel" value="{{ old('tel3') }}" placeholder="5678" /></td>
                </tr>
                <tr>
                    @if ($errors->has('tel1'))
                    <td colspan="2" class="form__error">
                        <ul>
                            @foreach($errors->get('tel1') as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </td>
                    @endif
                </tr>
                <tr>
                    @if ($errors->has('tel2'))
                    <td colspan="2" class="form__error">
                        <ul>
                            @foreach($errors->get('tel2') as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </td>
                    @endif
                </tr>
                <tr>
                    @if ($errors->has('tel3'))
                    <td colspan="2" class="form__error">
                        <ul>
                            @foreach($errors->get('tel3') as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </td>
                    @endif
                </tr>
                <tr>
                    <th>住所 <span class="required">※</span></th>
                    <td><input type="text" name="address" class="address" value="{{ old('address') }}" placeholder="例：東京都渋谷区千駄ヶ谷1-2-3" /></td>
                </tr>
                <tr>
                    @if ($errors->has('address'))
                    <td colspan="2" class="form__error">
                        <ul>
                            @foreach($errors->get('address') as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </td>
                    @endif
                </tr>
                <tr>
                    <th>建物名</th>
                    <td><input type="text" name="building" class="building" value="{{ old('building') }}" placeholder="例：千駄ヶ谷マンション101" /></td>
                </tr>
                <tr>
                    @if ($errors->has('building'))
                    <td colspan="2" class="form__error">
                        <ul>
                            @foreach($errors->get('building') as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </td>
                    @endif
                </tr>
                <tr>
                    <th>お問い合わせの種類 <span class="required">※</span></th>
                    <td><select name="category_id" class="category_id">
                            <option value="0">選択してください</option>
                            @foreach($categories as $category)
                            <option value="{{ $category['id'] }}">{{ $category['content'] }}</option>
                            @endforeach
                        </select></td>
                </tr>
                <tr>
                    @if ($errors->has('category_id'))
                    <td colspan="2" class="form__error">
                        <ul>
                            @foreach($errors->get('category_id') as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </td>
                    @endif
                </tr>
                <tr>
                    <th>お問い合わせ内容 <span class="required">※</span></th>
                    <td><textarea name="detail" class="detail" value="{{ old('detail') }}" placeholder="お問い合わせ内容をご記載ください"></textarea></td>
                </tr>
                <tr>
                    @if ($errors->has('detail'))
                    <td colspan="2" class="form__error">
                        <ul>
                            @foreach($errors->get('detail') as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </td>
                    @endif
                </tr>
                <tr>
                    <td colspan="2" class="form__button-row"><button type="submit" class="form__button-confirm">確認画面</button></td>
                </tr>
            </table>
        </form>
    </div>
</div>
@endsection