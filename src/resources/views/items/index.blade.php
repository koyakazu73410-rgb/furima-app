@extends('layouts.app')

@section('content')
    @php
        $activeTab = request('tab') === 'mylist' ? 'mylist' : 'recommend';
        $keyword = request('keyword');
    @endphp

    <section class="item-index">
        <h2 class="visually-hidden">商品一覧</h2>

        <nav class="item-index__tabs" aria-label="商品一覧の切り替え">
            <a
                href="{{ route('items.index', array_filter(['keyword' => $keyword])) }}"
                class="item-index__tab {{ $activeTab === 'recommend' ? 'item-index__tab--active' : '' }}"
            >
                おすすめ
            </a>
            <a
                href="{{ route('items.index', array_filter(['tab' => 'mylist', 'keyword' => $keyword])) }}"
                class="item-index__tab {{ $activeTab === 'mylist' ? 'item-index__tab--active' : '' }}"
            >
                マイリスト
            </a>
        </nav>

        <div class="item-grid">
            @forelse ($items as $item)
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

                        <h3 class="item-card__name">{{ $item->name }}</h3>
                    </a>
                </article>
            @empty
                <p class="item-index__empty">商品がありません。</p>
            @endforelse
        </div>
    </section>
@endsection
