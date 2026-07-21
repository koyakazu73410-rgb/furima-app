@extends('layouts.app')

@section('content')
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

    <article class="item-detail">
        <div class="item-detail__image-frame">
            @if ($imagePath)
                @if (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://']))
                    <img src="{{ $imagePath }}" alt="{{ $item->name }}の商品画像" class="item-detail__image">
                @elseif (file_exists(public_path($imagePath)))
                    <img src="{{ asset($imagePath) }}" alt="{{ $item->name }}の商品画像" class="item-detail__image">
                @else
                    <span class="item-detail__no-image">No image</span>
                @endif
            @else
                <span class="item-detail__no-image">No image</span>
            @endif
        </div>

        <div class="item-detail__content">
            <header class="item-detail__header">
                <h2 class="item-detail__title">{{ $item->name }}</h2>
                <p class="item-detail__brand">{{ $item->brand_name ?? 'ブランド名なし' }}</p>
                <p class="item-detail__price">¥{{ number_format($item->price) }} <span>（税込）</span></p>
            </header>

            <div class="item-detail__actions">
                <div class="item-detail__action">
                    @auth
                        @if ($item->likes->contains('user_id', auth()->id()))
                            <form method="POST" action="{{ route('likes.destroy', $item) }}" class="item-detail__like-form">
                                @csrf
                                @method('DELETE')

                                <button type="submit" aria-pressed="true" class="item-detail__icon-button">
                                    <img src="{{ asset('images/heart-liked.png') }}" alt="" aria-hidden="true" class="item-detail__icon-image">いいね解除</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('likes.store', $item) }}" class="item-detail__like-form">
                                @csrf

                                <button type="submit" aria-pressed="false" class="item-detail__icon-button">
                                    <img src="{{ asset('images/heart-default.png') }}" alt="" aria-hidden="true" class="item-detail__icon-image">いいね</button>
                            </form>
                        @endif
                    @else
                        <span class="item-detail__icon-button item-detail__icon-button--static" aria-hidden="true">
                            <img src="{{ asset('images/heart-default.png') }}" alt="" class="item-detail__icon-image">
                        </span>
                    @endauth
                    <span class="item-detail__count">{{ $item->likes->count() }}</span>
                    <span class="visually-hidden">いいね数：{{ $item->likes->count() }}</span>
                </div>

                <div class="item-detail__action">
                    <span class="item-detail__icon-button item-detail__icon-button--static" aria-hidden="true">
                        <img src="{{ asset('images/comment-balloon.png') }}" alt="" class="item-detail__icon-image item-detail__icon-image--comment">
                    </span>
                    <span class="item-detail__count">{{ $item->comments->count() }}</span>
                    <span class="visually-hidden">コメント数：{{ $item->comments->count() }}</span>
                </div>
            </div>

            @if ($item->purchase)
                <p class="item-detail__sold">Sold</p>
            @else
                <a href="{{ route('purchases.create', $item) }}" class="item-detail__purchase-button">購入手続きへ</a>
            @endif

            <section class="item-detail__section">
                <h3 class="item-detail__section-title">商品説明</h3>
                <p class="item-detail__description">{{ $item->description ?: '説明はありません。' }}</p>
                <p class="visually-hidden">出品者：{{ $item->user->name }}</p>
            </section>

            <section class="item-detail__section">
                <h3 class="item-detail__section-title">商品の情報</h3>

                <dl class="item-detail__info">
                    <div class="item-detail__info-row">
                        <dt>カテゴリー</dt>
                        <dd>
                            @forelse ($item->categories as $category)
                                <span class="item-detail__category">{{ $category->name }}</span>
                            @empty
                                <span>カテゴリーなし</span>
                            @endforelse
                        </dd>
                    </div>
                    <div class="item-detail__info-row">
                        <dt>商品の状態</dt>
                        <dd>{{ $item->condition }}</dd>
                    </div>
                </dl>
            </section>

            <section class="item-detail__comments">
                <h3 class="item-detail__comments-title">コメント({{ $item->comments->count() }})</h3>

                @forelse ($item->comments as $comment)
                    <article class="item-detail__comment">
                        @php
                            $commentUser = $comment->user;
                        @endphp

                        <div class="item-detail__comment-user">
                            @if ($commentUser?->profile_image)
                                <img
                                    src="{{ asset('storage/' . $commentUser->profile_image) }}"
                                    alt="{{ $commentUser->name }}のプロフィール画像"
                                    class="item-detail__comment-avatar"
                                >
                            @else
                                <span class="item-detail__comment-avatar" aria-hidden="true"></span>
                            @endif
                            <span class="item-detail__comment-name">{{ $commentUser?->name }}</span>
                        </div>
                        <p class="item-detail__comment-body">{{ $comment->comment }}</p>
                    </article>
                @empty
                    <p class="item-detail__empty-comment">コメントはありません。</p>
                @endforelse
            </section>

            @auth
                <section class="item-detail__comment-form-section">
                    <h3 class="item-detail__form-title">商品へのコメント</h3>

                    <form method="POST" action="{{ route('comments.store', $item) }}" class="item-detail__comment-form">
                        @csrf

                        <div>
                            <label for="comment" class="visually-hidden">コメント</label>
                            <textarea
                                id="comment"
                                name="comment"
                                rows="5"
                                class="item-detail__textarea"
                            >{{ old('comment') }}</textarea>
                            @error('comment')
                                <p class="item-detail__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="item-detail__comment-button">コメントを送信する</button>
                    </form>
                </section>
            @endauth
        </div>
    </article>
@endsection
