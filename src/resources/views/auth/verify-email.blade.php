<x-guest-layout>
    <section class="verify-page">
        <p class="verify-page__message">
            登録していただいたメールアドレスに認証メールを送付しました。<br>
            メール認証を完了してください。
        </p>

        @if (session('status') == 'verification-link-sent')
            <p class="verify-page__status">
                認証メールを再送しました。
            </p>
        @endif

        <a href="http://localhost:8025" class="verify-page__button">認証はこちらから</a>

        <form method="POST" action="{{ route('verification.send') }}" class="verify-page__form">
            @csrf

            <button type="submit" class="verify-page__resend">認証メールを再送する</button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="verify-page__form">
            @csrf

            <button type="submit" class="verify-page__logout">ログアウト</button>
        </form>
    </section>
</x-guest-layout>
