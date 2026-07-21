@extends('layouts.app')

@section('content')
    <section class="address-edit-page">
        <h2 class="address-edit-page__title">住所の変更<span class="visually-hidden">配送先変更</span></h2>

        <form method="POST" action="{{ route('purchases.address.update', $item) }}" class="address-edit-form">
            @csrf
            @method('PATCH')

            <div class="address-edit-form__group">
                <label for="postal_code" class="address-edit-form__label">郵便番号</label>
                <input
                    id="postal_code"
                    type="text"
                    name="postal_code"
                    value="{{ old('postal_code', $user->postal_code) }}"
                    class="address-edit-form__input"
                >

                @error('postal_code')
                    <p class="address-edit-form__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="address-edit-form__group">
                <label for="address" class="address-edit-form__label">住所</label>
                <input
                    id="address"
                    type="text"
                    name="address"
                    value="{{ old('address', $user->address) }}"
                    class="address-edit-form__input"
                >

                @error('address')
                    <p class="address-edit-form__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="address-edit-form__group">
                <label for="building" class="address-edit-form__label">建物名</label>
                <input
                    id="building"
                    type="text"
                    name="building"
                    value="{{ old('building', $user->building) }}"
                    class="address-edit-form__input"
                >

                @error('building')
                    <p class="address-edit-form__error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="address-edit-form__button">更新する</button>
        </form>

        <p class="address-edit-page__back"><a href="{{ route('purchases.create', $item) }}">購入画面へ戻る</a></p>
    </section>
@endsection
