<x-guest-layout>
    <section class="auth-page">
        <h2 class="auth-page__title">ログイン</h2>

        <x-auth-session-status class="auth-page__status" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="auth-form">
            @csrf

            <div class="auth-form__group">
                <label for="email" class="auth-form__label">メールアドレス</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    autofocus
                    autocomplete="username"
                    class="auth-form__input"
                >
                <x-input-error :messages="$errors->get('email')" class="auth-form__error" />
            </div>

            <div class="auth-form__group">
                <label for="password" class="auth-form__label">パスワード</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    autocomplete="current-password"
                    class="auth-form__input"
                >
                <x-input-error :messages="$errors->get('password')" class="auth-form__error" />
            </div>

            <button type="submit" class="auth-form__button">ログインする</button>

            <a href="{{ route('register') }}" class="auth-form__link">会員登録はこちら</a>
        </form>
    </section>
</x-guest-layout>
