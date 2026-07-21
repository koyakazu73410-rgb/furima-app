@extends('layouts.app')

@section('content')
    <section class="sell-page">
        <h2 class="sell-page__title">商品の出品</h2>
        <p class="visually-hidden">商品出品</p>

        <form
            method="POST"
            action="{{ route('items.store') }}"
            enctype="multipart/form-data"
            class="sell-form"
        >
            @csrf

            <div class="sell-form__group">
                <label for="image" class="sell-form__label">商品画像</label>
                <div class="sell-form__image-box">
                    <input
                        id="image"
                        type="file"
                        name="image"
                        accept=".jpeg,.png,image/jpeg,image/png"
                        class="sell-form__file-input"
                    >
                    <label for="image" class="sell-form__image-button">画像を選択する</label>
                </div>

                @error('image')
                    <p class="sell-form__error">{{ $message }}</p>
                @enderror
            </div>

            <section class="sell-form__section">
                <h3 class="sell-form__section-title">商品の詳細</h3>

                <fieldset class="sell-form__fieldset">
                    <legend class="sell-form__label">カテゴリ</legend>

                    <div class="sell-form__categories">
                        @foreach ($categories as $category)
                            <label class="sell-form__category">
                                <input
                                    type="checkbox"
                                    name="categories[]"
                                    value="{{ $category->id }}"
                                    @checked(in_array($category->id, old('categories', [])))
                                >
                                <span>{{ $category->name }}</span>
                            </label>
                        @endforeach
                    </div>

                    @error('categories')
                        <p class="sell-form__error">{{ $message }}</p>
                    @enderror

                    @error('categories.*')
                        <p class="sell-form__error">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div class="sell-form__group">
                    <label for="condition" class="sell-form__label">商品状態</label>
                    <select id="condition" name="condition" class="sell-form__select">
                        <option value="">選択してください</option>
                        <option value="良好" @selected(old('condition') === '良好')>良好</option>
                        <option value="目立った傷や汚れなし" @selected(old('condition') === '目立った傷や汚れなし')>
                            目立った傷や汚れなし
                        </option>
                        <option value="やや傷や汚れあり" @selected(old('condition') === 'やや傷や汚れあり')>
                            やや傷や汚れあり
                        </option>
                        <option value="状態が悪い" @selected(old('condition') === '状態が悪い')>
                            状態が悪い
                        </option>
                    </select>

                    @error('condition')
                        <p class="sell-form__error">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            <section class="sell-form__section">
                <h3 class="sell-form__section-title">商品名と説明</h3>

                <div class="sell-form__group">
                    <label for="name" class="sell-form__label">商品名</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="sell-form__input"
                    >

                    @error('name')
                        <p class="sell-form__error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sell-form__group">
                    <label for="brand_name" class="sell-form__label">ブランド名</label>
                    <input
                        id="brand_name"
                        type="text"
                        name="brand_name"
                        value="{{ old('brand_name') }}"
                        class="sell-form__input"
                    >

                    @error('brand_name')
                        <p class="sell-form__error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sell-form__group">
                    <label for="description" class="sell-form__label">商品説明</label>
                    <textarea
                        id="description"
                        name="description"
                        class="sell-form__textarea"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <p class="sell-form__error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sell-form__group">
                    <label for="price" class="sell-form__label">販売価格</label>
                    <div class="sell-form__price-wrap">
                        <span class="sell-form__price-symbol">¥</span>
                        <input
                            id="price"
                            type="text"
                            name="price"
                            value="{{ old('price') }}"
                            class="sell-form__input sell-form__price-input"
                        >
                    </div>

                    @error('price')
                        <p class="sell-form__error">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            <button type="submit" class="sell-form__button">出品する</button>
        </form>
    </section>
@endsection
