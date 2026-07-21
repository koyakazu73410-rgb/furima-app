<x-guest-layout>
    <section class="auth-page auth-page--register">
        <h2 class="auth-page__title">会員登録</h2>

        <form method="POST" action="{{ route('register') }}" class="auth-form">
            @csrf

            <div class="auth-form__group">
                <label for="name" class="auth-form__label">ユーザー名</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    autofocus
                    autocomplete="name"
                    class="auth-form__input"
                >
                <x-input-error :messages="$errors->get('name')" class="auth-form__error" />
            </div>

            <div class="auth-form__group">
                <label for="email" class="auth-form__label">メールアドレス</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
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
                    autocomplete="new-password"
                    class="auth-form__input"
                >
                <x-input-error :messages="$errors->get('password')" class="auth-form__error" />
            </div>

            <div class="auth-form__group">
                <label for="password_confirmation" class="auth-form__label">確認用パスワード</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    autocomplete="new-password"
                    class="auth-form__input"
                >
                <x-input-error :messages="$errors->get('password_confirmation')" class="auth-form__error" />
            </div>

            <button type="submit" class="auth-form__button">登録する</button>

            <a href="{{ route('login') }}" class="auth-form__link">ログインはこちら</a>
        </form>
    </section>
</x-guest-layout>
