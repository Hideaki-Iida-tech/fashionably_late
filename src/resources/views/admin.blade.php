@extends('layouts.app')
@section('css')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">

@endsection
@section('link')
<div>
    <form action="/logout" method="post">
        @csrf
        <button type="submit" class="logout-button">logout</button>
    </form>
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
        <form action="/admin/search" id="search-form" class="search-form" method="get">
            @csrf
            <input type="text" class="name-email" name="name-email" value="{{ request('name-email')}}" placeholder="名前やメールアドレスを入力してください" />
            <div class="select__wrap">
                <select name="gender" class="gender">
                    <option value="0" {{ request('gender') == 0 ? 'selected' : '' }}>性別</option>
                    <option value="1" {{ request('gender') == 1 ? 'selected' : '' }}>男性</option>
                    <option value="2" {{ request('gender') == 2 ? 'selected' : '' }}>女性</option>
                    <option value="3" {{ request('gender') == 3 ? 'selected' : '' }}>その他</option>
                </select>
            </div>
            <div class="select__wrap">
                <select name="category_id" class="category_id">
                    <option value="0" {{ request('category_id') == 0 ? 'selected' : '' }}>お問い合わせの種類</option>
                    @foreach($categories as $category)
                    <option value="{{ $category['id'] }}" {{ request('category_id') == $category['id'] ? 'selected' : '' }}>{{ $category['content'] }}</option>
                    @endforeach
                </select>
            </div>
            <input type="date" name="date" class="date" value="{{ request('date') }}" />
            <button class="form__button-search" type="submit">検索</button>
            <button class="form__button-reset" type="submit" form="reset__form">リセット</button>
        </form>
        <form action="/admin" method="post" id="reset__form">
            @csrf
            {{--リセットボタンは上のフォームにあり。--}}
        </form>

    </div>
    <div class="admin__menu--lower">
        <form class="form__export" action="" method="">

            <button class="form__button-export" type="submit" name="action" value="export" form="search-form">エクスポート</button>
        </form>
        <div class="paginate-link d-flex my-2 small">
            {{ $contacts->links('pagination::bootstrap-4') }}
        </div>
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
            @foreach($contacts as $contact)
            <tr class="search-result__content">
                <form class="form-history">
                    <input type="hidden" name="id" value="{{ $contact['id'] }}" />
                    <td>{{ $contact['last_name'] }}　{{ $contact['first_name'] }}</td>
                    <td>{{ $contact['gender_content'] }}</td>
                    <td>{{ $contact['email']}}</td>
                    <td>{{ $contact['category']['content']}}</td>
                    <td class="button-cell">
                        <button class="form__button-detail" type="button"
                            data-id="{{ $contact['id'] }}"
                            data-last-name="{{ $contact['last_name'] }}"
                            data-first-name="{{ $contact['first_name'] }}"
                            data-gender-content="{{ $contact['gender_content'] }}"
                            data-email="{{ $contact['email'] }}"
                            data-tel="{{ $contact['tel'] }}"
                            data-address="{{ $contact['address'] }}"
                            data-building="{{ $contact['building'] }}"
                            data-category="{{ optional($contact->category)->content }}"
                            data-detail="{{ $contact['detail'] }}">
                            詳細
                        </button>
                    </td>
                </form>
            </tr>
            @endforeach

        </table>
    </div>
</div>
<dialog id="detailModal">
    <form method="dialog">
        <div class="modal__header">
            <button type="button" id="closeModal" class="modal__close" aria-label="閉じる">✕</button>
        </div>

    </form>
    <div class="modal__table">
        <table class="modal__table-inner">
            <tr>
                <th>住所</th>
                <td id="m_name"></td>
            </tr>
            <tr>
                <th>性別</th>
                <td id="m_gender"></td>
            </tr>
            <tr>
                <th>メールアドレス</th>
                <td id="m_email"></td>
            </tr>
            <tr>
                <th>電話番号</th>
                <td id="m_tel"></td>
            </tr>
            <tr>
                <th>住所</th>
                <td id="m_address"></td>
            </tr>
            <tr>
                <th>建物名</th>
                <td id="m_building"></td>
            </tr>
            <tr>
                <th>お問い合わせの種類</th>
                <td id="m_category"></td>
            </tr>
            <tr>
                <th>お問い合わせ内容</th>
                <td id="m_detail"></td>
            </tr>
        </table>
    </div>

    <div class="modal__button-row">
        <form action="/admin/delete" method="post">
            @csrf
            <input type="hidden" id="m_itemId" name="item_id" />

            <button type="submit" class="modal__button-delete" id="delete">削除</button>
        </form>
    </div>
</dialog>

<script>
    const modal = document.getElementById('detailModal');

    const nameEl = document.getElementById('m_name');
    const genderEl = document.getElementById('m_gender');
    const emailEl = document.getElementById('m_email');
    const telEl = document.getElementById('m_tel');
    const addrEl = document.getElementById('m_address');
    const bldgEl = document.getElementById('m_building');
    const catEl = document.getElementById('m_category');
    const detailEl = document.getElementById('m_detail');
    const hiddenId = document.getElementById('m_itemId');

    document.querySelectorAll('.form__button-detail').forEach((btn) => {
        btn.addEventListener('click', () => {

            const d = btn.dataset;

            nameEl.textContent = `${d.lastName ?? ''}　${d.firstName ?? ''}`;
            genderEl.textContent = d.genderContent ?? '';
            emailEl.textContent = d.email ?? '';
            telEl.textContent = d.tel ?? '';
            addrEl.textContent = d.address ?? '';
            bldgEl.textContent = d.building ?? '';
            catEl.textContent = d.category ?? '';
            detailEl.textContent = d.detail ?? '';

            hiddenId.value = d.id ?? '';
            modal.showModal();
        });
    });

    document.getElementById('closeModal').addEventListener('click', () => {
        modal.close(); // 必要なら modal.close('ok') などで returnValue セット可
    });
</script>
@endsection