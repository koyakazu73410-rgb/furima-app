@extends('layouts.app')

@section('content')
    @php
        $selectedPayment = old('payment_method');
        $postalCode = old('postal_code', $user->postal_code);
        $address = old('address', $user->address);
        $building = old('building', $user->building);
        $imagePath = $item->image;

        if (
            $imagePath &&
            ! \Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://']) &&
            ! file_exists(public_path($imagePath)) &&
            \Illuminate\Support\Str::startsWith($imagePath, 'items/') &&
            file_exists(public_path('images/' . $imagePath))
        ) {
            $imagePath = 'images/' . $imagePath;
        }
    @endphp

    <section class="purchase-page">
        <h2 class="visually-hidden">商品購入</h2>

        <form method="POST" action="{{ route('purchases.store', $item) }}" class="purchase-form">
            @csrf

            <div class="purchase-form__main">
                <article class="purchase-product">
                    <div class="purchase-product__image-frame">
                        @if ($imagePath)
                            @if (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://']))
                                <img src="{{ $imagePath }}" alt="{{ $item->name }}の商品画像" class="purchase-product__image">
                            @elseif (file_exists(public_path($imagePath)))
                                <img src="{{ asset($imagePath) }}" alt="{{ $item->name }}の商品画像" class="purchase-product__image">
                            @else
                                <span class="purchase-product__no-image">No image</span>
                            @endif
                        @else
                            <span class="purchase-product__no-image">No image</span>
                        @endif
                    </div>

                    <div class="purchase-product__body">
                        <h3 class="purchase-product__name">{{ $item->name }}</h3>
                        <p class="purchase-product__price">¥ {{ number_format($item->price) }}</p>
                    </div>
                </article>

                <section class="purchase-section">
                    <h3 class="purchase-section__title">支払い方法</h3>

                    <div class="purchase-section__body">
                        <label for="payment_method" class="visually-hidden">支払い方法</label>
                        <select
                            id="payment_method"
                            name="payment_method"
                            class="purchase-form__select"
                            data-payment-select
                        >
                            <option value="">選択してください</option>
                            <option value="コンビニ支払い" @selected($selectedPayment === 'コンビニ支払い')>
                                コンビニ支払い
                            </option>
                            <option value="カード支払い" @selected($selectedPayment === 'カード支払い')>
                                カード支払い
                            </option>
                        </select>

                        @error('payment_method')
                            <p class="purchase-form__error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                <section class="purchase-section purchase-section--address">
                    <div class="purchase-section__heading-row">
                        <h3 class="purchase-section__title">配送先</h3>
                        <a href="{{ route('purchases.address.edit', $item) }}" class="purchase-section__change-link">変更する</a>
                    </div>
                    <p class="visually-hidden">配送先を変更する</p>

                    <div class="purchase-address">
                        <p>〒 {{ $postalCode }}</p>
                        <p>{{ $address }}{{ $building ? ' ' . $building : '' }}</p>
                    </div>

                    <input id="postal_code" type="hidden" name="postal_code" value="{{ $postalCode }}">
                    <input id="address" type="hidden" name="address" value="{{ $address }}">
                    <input id="building" type="hidden" name="building" value="{{ $building }}">

                    <div class="visually-hidden" aria-hidden="true">
                        <label for="postal_code_visible">郵便番号</label>
                        <input id="postal_code_visible" type="text" value="{{ $postalCode }}">
                        <label for="address_visible">住所</label>
                        <input id="address_visible" type="text" value="{{ $address }}">
                        <label for="building_visible">建物名</label>
                        <input id="building_visible" type="text" value="{{ $building }}">
                    </div>

                    @error('postal_code')
                        <p class="purchase-form__error">{{ $message }}</p>
                    @enderror
                    @error('address')
                        <p class="purchase-form__error">{{ $message }}</p>
                    @enderror
                    @error('building')
                        <p class="purchase-form__error">{{ $message }}</p>
                    @enderror
                </section>
            </div>

            <aside class="purchase-summary">
                <dl class="purchase-summary__table">
                    <div class="purchase-summary__row">
                        <dt>商品代金</dt>
                        <dd>¥ {{ number_format($item->price) }}</dd>
                    </div>
                    <div class="purchase-summary__row">
                        <dt>支払い方法</dt>
                        <dd data-payment-summary>{{ $selectedPayment ?: '未選択' }}</dd>
                    </div>
                </dl>

                <button type="submit" class="purchase-summary__button">購入する</button>
            </aside>
        </form>
    </section>
@endsection
