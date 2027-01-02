# NR Awesome Groupware

New Relic による可観測性学習を目的としたグループウェアアプリケーションです。  
Laravel 12 で構築した多機能な業務システムに New Relic PHP エージェントを組み込み、  
APM・ログ・カスタムイベント・アラートの挙動を実際のトラフィックで体験できます。

---

## 機能一覧

| ドメイン | 概要 |
|---------|------|
| **OrganizationUser** | 組織・部署のCRUD、ユーザープロフィール・アバター管理 |
| **Authentication** | メール/パスワード認証（Laravel Breeze）、パスワードリセット、管理者フラグ |
| **NotificationSystem** | アプリ内通知、未読バッジ（5秒ポーリング）、既読管理 |
| **CalendarManagement** | 予定の作成・月ビュー、参加者招待、参加ステータス管理 |
| **Messaging** | 内部メール（受信・送信・返信）、未読管理 |
| **Chat** | グループチャット、ファイル添付、既読人数表示（5秒ポーリング） |
| **FileManagement** | フォルダ管理、ファイルアップロード・ダウンロード・バージョン管理 |
| **BulletinBoard** | カテゴリ付き掲示板、コメント投稿 |
| **FileSharing** | 共有リンク生成（公開/限定）、有効期限・パスワード保護 |
| **TaskManagement** | かんばんボード（個人/チーム）、タスクのカラム移動・担当者・期限・優先度・コメント |
| **Workflow** | 申請テンプレート、フォームフィールド定義、1段階承認フロー |
| **ContactManagement** | 連絡先CRUD、グループ管理、CSVインポート |
| **DailyReport** | 日報の作成・一覧・月ビュー、上長コメント |
| **WebDatabase** | カスタムテーブル定義（text/number/date/select/boolean）、レコード管理、CSVインポート |
| **Search** | 掲示板・タスク・日報・連絡先の横断キーワード検索、ドメイン別絞り込み |
| **VisualCollaboration** | 付箋ボード（固定グリッド）、ノード間エッジ、テンプレート（KPT/ブレスト/ブランク） |
| **FacilityManagement** | 施設マスタ管理、予約・重複チェック・月ビュー |
| **SystemAdministration** | 管理者画面（/admin）、ユーザー招待/停止、デモデータ生成 |

---

## 技術スタック

- **PHP 8.5 + Laravel 12**
- **Laravel Breeze**（Blade + Tailwind CSS）
- **SQLite**（開発環境）/ **MySQL**（Docker環境）
- **New Relic PHP エージェント**（APM・ログ・カスタム属性・カスタムイベント）
- **ポーリング方式**（WebSocket不使用、5秒間隔）
- **Playwright**（シナリオテスト）

---

## ディレクトリ構成

```
app/
  Domains/              ← ドメイン駆動設計（各ドメインにControllers/Models/Services）
  Http/
    Middleware/         ← New Relic計装ミドルウェア
resources/views/
  layouts/              ← グローバルナビ付きベースレイアウト
  domains/              ← ドメイン別Bladeビュー
routes/
  web.php               ← 全ルート定義
database/
  migrations/           ← 全ドメインのマイグレーション
scenario-tests/         ← Playwrightシナリオテスト
docker/                 ← nginx・supervisord設定
```

---

## ローカル開発環境のセットアップ

```bash
# 依存インストール
composer install
npm install

# 環境設定
cp .env.example .env
php artisan key:generate

# SQLite用データベース作成
touch database/database.sqlite

# マイグレーション＆シード
php artisan migrate --seed

# フロントエンドビルド
npm run dev

# 開発サーバー起動
php artisan serve
```

---

## Docker環境での起動

コンテキストルートは `nr-awesome-groupware-work/` を想定しています。  
New Relic ライセンスキーなどの機密情報は `.env` で渡してください。

```bash
# nr-awesome-groupware-work/ 直下で実行
docker compose up --build
```

---

## New Relic 計装レベル

このアプリは3段階の計装レベルで動作します（`nr-php-security-extension` パッケージで切り替え）。

| レベル | 内容 |
|-------|------|
| **base** | New Relic PHPエージェントのみ（トランザクション名・例外ハンドリング） |
| **lv1** | base + カスタムトランザクション属性（user.id, http.route 等） |
| **lv2** | lv1 + セキュリティイベント検知（パターンマッチ・ビジネスロジック計装） |

---

## テスト

```bash
# PHPUnit（Unit/Feature）
php artisan test

# Playwrightシナリオテスト（scenario-tests/）
cd scenario-tests
npm install
npx playwright test
```

20人のユーザーが、普段の業務をまねて各機能を操作します。攻撃データと見分けるための、正常なアクセスです。

| 環境変数 | 内容 | 既定値 |
| --- | --- | --- |
| `BASE_URL` | 操作するアプリのURL | `http://awesome-groupware` |
| `SCENARIO_WORKERS` | 同時に操作する人数（最大20） | `10` |
| `INTERVAL_MINUTES` | 次の実行までの間隔（分）。`0`なら終わるとすぐ次を始める | `60` |

ユーザーを増やすときは、`database/seeders/ScenarioUserSeeder.php`と`scenario-tests/tests/users.ts`の両方に追加します。

---

## 開発ルール

- ドメインごとに `app/Domains/{DomainName}/` 以下にControllers・Models・Servicesを配置する
- 全ルートは `routes/web.php` に集約する
- 新しい機能は `docs/features-mvp.md` のMVPスコープを参照してから実装する
- フルスタック実装の理想形は `docs/features-full.md` に記載
- New Relic 計装コードはアプリロジックと混在させず、ミドルウェアまたは `nr-php-security-extension` パッケージに分離する
- UIはBlade + Tailwind CSS（外部UIライブラリ不使用）
- リアルタイム更新はポーリング方式（WebSocket不使用）
- ファイルストレージは `storage disk local`（外部ストレージ不使用）
