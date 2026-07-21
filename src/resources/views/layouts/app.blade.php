<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Furima App</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
    
    <header class="site-header">
        <h1 class="site-header__brand">
            <a href="{{ route('items.index') }}">
                <img
                    src="{{ asset('images/coachtech-logo.png') }}"
                    alt="COACHTECH"
                    class="site-header__logo"
                >
            </a>
        </h1>

        <nav class="site-header__nav">
            <form method="GET" action="{{ route('items.index') }}" class="site-header__search">
                @if (request('tab'))
                    <input type="hidden" name="tab" value="{{ request('tab') }}">
                @endif
                <input
                    type="text"
                    name="keyword"
                    value="{{ request('keyword') }}"
                    placeholder="なにをお探しですか？"
                    class="site-header__search-input"
                >
            </form>
            @auth
                <form method="POST" action="{{ route('logout') }}" class="site-header__logout">
                    @csrf
                    <button type="submit" class="site-header__link site-header__logout-button">ログアウト</button>
                </form>
                <a href="{{ route('mypage.index') }}" class="site-header__link">マイページ</a>
                <a href="{{ route('items.create') }}" class="site-header__sell-link">出品</a>
            @else
                <a href="{{ route('login') }}" class="site-header__link">ログイン</a>
                <a href="{{ route('mypage.index') }}" class="site-header__link">マイページ</a>
            @endauth
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

</body>
</html>
