@extends('layouts.app')

@section('content')
    <section class="profile-edit-page">
        <h2 class="profile-edit-page__title">プロフィール設定</h2>
        <p class="visually-hidden">プロフィール編集</p>

        <form
            method="POST"
            action="{{ route('mypage.profile.update') }}"
            enctype="multipart/form-data"
            class="profile-edit-form"
        >
            @csrf
            @method('PATCH')

            <div class="profile-edit-form__image-row">
                <div class="profile-edit-form__image-frame">
                    @if ($user->profile_image)
                        <img
                            src="{{ asset('storage/' . $user->profile_image) }}"
                            alt="{{ $user->name }}のプロフィール画像"
                            class="profile-edit-form__image"
                        >
                    @else
                        <span class="profile-edit-form__no-image">画像なし</span>
                    @endif
                </div>

                <div class="profile-edit-form__file-wrap">
                    <p class="visually-hidden">現在のプロフィール画像</p>
                    <label for="profile_image" class="profile-edit-form__file-button">画像を選択する</label>
                    <input
                        id="profile_image"
                        type="file"
                        name="profile_image"
                        accept="image/jpeg,image/png"
                        class="profile-edit-form__file-input"
                    >

                    @error('profile_image')
                        <p class="profile-edit-form__error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="profile-edit-form__group">
                <label for="name" class="profile-edit-form__label">ユーザー名</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    maxlength="20"
                    class="profile-edit-form__input"
                >

                @error('name')
                    <p class="profile-edit-form__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="profile-edit-form__group">
                <label for="postal_code" class="profile-edit-form__label">郵便番号</label>
                <input
                    id="postal_code"
                    type="text"
                    name="postal_code"
                    value="{{ old('postal_code', $user->postal_code) }}"
                    class="profile-edit-form__input"
                >

                @error('postal_code')
                    <p class="profile-edit-form__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="profile-edit-form__group">
                <label for="address" class="profile-edit-form__label">住所</label>
                <input
                    id="address"
                    type="text"
                    name="address"
                    value="{{ old('address', $user->address) }}"
                    class="profile-edit-form__input"
                >

                @error('address')
                    <p class="profile-edit-form__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="profile-edit-form__group">
                <label for="building" class="profile-edit-form__label">建物名</label>
                <input
                    id="building"
                    type="text"
                    name="building"
                    value="{{ old('building', $user->building) }}"
                    class="profile-edit-form__input"
                >

                @error('building')
                    <p class="profile-edit-form__error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="profile-edit-form__button">更新する</button>
        </form>
    </section>
@endsection
