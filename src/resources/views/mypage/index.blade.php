@extends('layouts.app')

@section('content')
    <section class="mypage">
        <h2 class="visually-hidden">マイページ</h2>

        <header class="mypage-profile">
            <div class="mypage-profile__image-frame">
                @if ($user->profile_image)
                    <img
                        src="{{ asset('storage/' . $user->profile_image) }}"
                        alt="{{ $user->name }}のプロフィール画像"
                        class="mypage-profile__image"
                    >
                @else
                    <span class="mypage-profile__no-image">画像なし</span>
                @endif
            </div>

            <div class="mypage-profile__body">
                <p class="mypage-profile__name">{{ $user->name }}</p>
                <p class="visually-hidden">ユーザー名：{{ $user->name }}</p>
            </div>

            <a href="{{ route('mypage.profile.edit') }}" class="mypage-profile__edit-link">プロフィールを編集</a>
        </header>

        <nav class="mypage-tabs" aria-label="マイページ商品一覧の切り替え">
            <a
                href="{{ route('mypage.index', ['page' => 'sell']) }}"
                class="mypage-tabs__link {{ $page === 'sell' ? 'mypage-tabs__link--active' : '' }}"
            >
                出品した商品
            </a>
            <a
                href="{{ route('mypage.index', ['page' => 'buy']) }}"
                class="mypage-tabs__link {{ $page === 'buy' ? 'mypage-tabs__link--active' : '' }}"
            >
                購入した商品
            </a>
        </nav>

        @if ($page === 'buy')
            <section class="mypage-items">
                <h3 class="visually-hidden">購入した商品一覧</h3>

                <div class="item-grid mypage-items__grid">
                    @forelse ($buyItems as $item)
                        @php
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

                        <article class="item-card">
                            <a href="{{ route('items.show', $item) }}" class="item-card__link">
                                <div class="item-card__image-frame">
                                    @if ($imagePath)
                                        @if (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://']))
                                            <img src="{{ $imagePath }}" alt="{{ $item->name }}の商品画像" class="item-card__image">
                                        @elseif (file_exists(public_path($imagePath)))
                                            <img src="{{ asset($imagePath) }}" alt="{{ $item->name }}の商品画像" class="item-card__image">
                                        @else
                                            <span class="item-card__no-image">No image</span>
                                        @endif
                                    @else
                                        <span class="item-card__no-image">No image</span>
                                    @endif

                                    @if ($item->purchase)
                                        <span class="item-card__sold">Sold</span>
                                    @endif
                                </div>
                                <h4 class="item-card__name">{{ $item->name }}</h4>
                                <p class="visually-hidden">価格：¥{{ number_format($item->price) }}</p>
                            </a>
                        </article>
                    @empty
                        <p class="mypage-items__empty">購入した商品はありません。</p>
                    @endforelse
                </div>
            </section>
        @else
            <section class="mypage-items">
                <h3 class="visually-hidden">出品した商品一覧</h3>

                <div class="item-grid mypage-items__grid">
                    @forelse ($sellItems as $item)
                        @php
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

                        <article class="item-card">
                            <a href="{{ route('items.show', $item) }}" class="item-card__link">
                                <div class="item-card__image-frame">
                                    @if ($imagePath)
                                        @if (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://']))
                                            <img src="{{ $imagePath }}" alt="{{ $item->name }}の商品画像" class="item-card__image">
                                        @elseif (file_exists(public_path($imagePath)))
                                            <img src="{{ asset($imagePath) }}" alt="{{ $item->name }}の商品画像" class="item-card__image">
                                        @else
                                            <span class="item-card__no-image">No image</span>
                                        @endif
                                    @else
                                        <span class="item-card__no-image">No image</span>
                                    @endif

                                    @if ($item->purchase)
                                        <span class="item-card__sold">Sold</span>
                                    @endif
                                </div>
                                <h4 class="item-card__name">{{ $item->name }}</h4>
                                <p class="visually-hidden">価格：¥{{ number_format($item->price) }}</p>
                            </a>
                        </article>
                    @empty
                        <p class="mypage-items__empty">出品した商品はありません。</p>
                    @endforelse
                </div>
            </section>
        @endif
    </section>
@endsection
