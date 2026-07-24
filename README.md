# coachtech フリマアプリ

coachtech模擬案件のフリマアプリです。

## 使用技術（実行環境）

- PHP 8.4
- Laravel 13
- MySQL 8.0.26
- Nginx 1.21.1
- Docker / Docker Compose
- Vite
- Alpine.js
- Pest
- Mailhog
- Stripe Checkout

## ER図

diagrams.net（draw.io）で以下のファイルを開いてください。

```text
docs/er-diagram.drawio
```

## 環境構築

### 1. リポジトリを取得

```bash
git clone <リポジトリURL>
cd furima-app
```

### 2. Dockerを起動

```bash
docker compose up -d --build
```

アプリケーションは以下で確認できます。

```text
http://localhost:81
```

### 3. PHPパッケージをインストール

```bash
docker compose exec -w /var/www php composer install
```

### 4. 環境変数を設定

```bash
cp src/.env.example src/.env
```

`src/.env` をDocker環境に合わせて設定してください。

```env
APP_URL=http://localhost:81

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_pass

MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null

STRIPE_KEY=
STRIPE_SECRET=
```

Stripeを使用する場合は、Stripeダッシュボードのテスト環境で取得したキーを設定してください。

```env
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
```

本番キー `pk_live_...` / `sk_live_...` は使用しないでください。

### 5. アプリケーションキーを作成

```bash
docker compose exec -w /var/www php php artisan key:generate
```

### 6. マイグレーションを実行

```bash
docker compose exec -w /var/www php php artisan migrate
```

### 7. Seederを実行

```bash
docker compose exec -w /var/www php php artisan db:seed
```

カテゴリ14件と初期商品データが登録されます。

### 8. storageリンクを作成

プロフィール画像・商品画像を表示するために、storageリンクを作成してください。

```bash
docker compose exec -w /var/www php php artisan storage:link
```

### 9. Nodeパッケージをインストール

`src` ディレクトリで実行してください。

```bash
cd src
npm install
```

### 10. Viteを起動

開発時は以下を実行します。

```bash
npm run dev
```

提出前や本番確認用にビルドする場合は以下を実行します。

```bash
npm run build
```

## Mailhog

メール認証の確認にはMailhogを使用します。

```text
http://localhost:8025
```

会員登録後、認証メールがMailhogに届きます。

## Stripe

購入機能ではStripe Checkoutを使用します。

- カード支払い
- コンビニ支払い

`.env` にStripeのテストキーを設定してください。

```env
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
```

環境変数を変更した後は設定キャッシュをクリアしてください。

```bash
docker compose exec -w /var/www php php artisan config:clear
```

カード支払いの確認にはStripeのテストカードを使用できます。

```text
カード番号: 4242 4242 4242 4242
有効期限: 任意の未来日
CVC: 任意の3桁
```

テスト環境のため、実際の請求は発生しません。

## テスト実行

```bash
docker compose exec -w /var/www php php artisan test
```

またはComposer経由で実行できます。

```bash
docker compose exec -w /var/www php composer test
```

## 主要URL

| 画面 | URL |
| --- | --- |
| 商品一覧 | `http://localhost:81/` |
| 会員登録 | `http://localhost:81/register` |
| ログイン | `http://localhost:81/login` |
| マイページ | `http://localhost:81/mypage` |
| 商品出品 | `http://localhost:81/sell` |
| Mailhog | `http://localhost:8025` |

## 補足

- `laravel-lang` は使用していません。
- バリデーションメッセージは `lang/ja/validation.php` で管理しています。
- `.env` はGit管理に含めないでください。
- Stripeキーは必ずテストキーを使用してください。
