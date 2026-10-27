# NR Awesome Groupware - 実装計画（サブエージェント向け仕様）

> MVP スコープは `features-mvp.md` を参照。このドキュメントはサブエージェントへの実装指示書です。

---

## アーキテクチャ概要

```
app/
  Domains/
    OrganizationUser/        ← 基盤（全ドメインが依存）
    Authentication/          ← Breeze + Admin ミドルウェア
    NotificationSystem/      ← 横断基盤
    CalendarManagement/
    Communication/
      Messaging/
      Chat/
    FileManagement/
    InformationSharing/
      BulletinBoard/
      FileSharing/
    TaskWorkflow/
      TaskManagement/
      Workflow/
    ContactManagement/
    DailyReport/
    DataManagement/
      Database/
      Search/
    VisualCollaboration/
    FacilityManagement/
    SystemAdministration/
resources/views/
  layouts/
    app.blade.php             ← グローバルナビ込みのベースレイアウト
  components/
    notification-bell.blade.php
  domains/
    {domain}/                 ← ドメイン別ビュー
routes/
  web.php                     ← 全ルートを集約（またはdomain別にinclude）
database/
  migrations/                 ← 全ドメインのマイグレーション
```

---

## 技術スタック

- PHP 8.5.11 + Laravel 12
- Laravel Breeze (Blade + Tailwind CSS)
- SQLite（開発環境）
- ポーリング方式（WebSocket 不使用）
- storage disk local

---

## Phase 0: 共通セットアップ（直列・最初に1回のみ）

```bash
composer create-project laravel/laravel . "^12.0"
composer require laravel/breeze
php artisan breeze:install blade --dark
npm install && npm run build
```

### .env 設定（SQLite）

```ini
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

```bash
touch database/database.sqlite
```

### tailwind.config.js

`content` 配列に追加:
```js
"./app/Domains/**/*.php",
```

### resources/views/layouts/app.blade.php

グローバルナビゲーションに含めるリンク:
- ダッシュボード（/dashboard）
- カレンダー（/calendar）
- メッセージ（/messages）
- チャット（/chat）
- 掲示板（/bulletin）
- ファイル管理（/files）
- ファイル共有（/file-sharing）
- タスク（/tasks）
- ワークフロー（/workflow）
- アドレス帳（/contacts）
- 日報（/daily-reports）
- データベース（/databases）
- ビジュアルボード（/visual-boards）
- 施設予約（/facilities）
- 全文検索（/search）
- 通知（/notifications）
- 管理（/admin） ※is_admin=trueの場合のみ表示

### resources/views/components/notification-bell.blade.php

ポーリングで未読数を取得してベルアイコンに表示するコンポーネント:
```html
<div x-data="{ count: 0 }" x-init="setInterval(() => fetch('/notifications/unread-count').then(r=>r.json()).then(d=>count=d.count), 5000)">
  <a href="/notifications" class="relative">
    🔔
    <span x-show="count > 0" x-text="count" class="...badge..."></span>
  </a>
</div>
```
（Alpine.js は Breeze が同梱）

---

## Phase 1: 基盤ドメイン（直列）

### Phase 1-1: OrganizationUser

#### テーブル設計

**organizations**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| name | string | 部署名 |
| parent_id | bigint nullable FK | 親組織 |
| description | text nullable | |
| timestamps | | |

**users（Laravel デフォルト拡張）**

追加マイグレーション:
| カラム | 型 | 備考 |
|--------|-----|------|
| organization_id | bigint nullable FK | 主所属組織 |
| phone | string nullable | |
| avatar | string nullable | storage path |
| bio | text nullable | |
| is_admin | boolean default false | |
| is_active | boolean default true | |

**organization_user（ピボット）**
| カラム | 型 | 備考 |
|--------|-----|------|
| organization_id | bigint FK | |
| user_id | bigint FK | |
| role | string default 'member' | 'admin' or 'member' |

#### ルート

```
GET    /organizations              → OrganizationController@index
GET    /organizations/create       → OrganizationController@create
POST   /organizations              → OrganizationController@store
GET    /organizations/{id}         → OrganizationController@show
GET    /organizations/{id}/edit    → OrganizationController@edit
PUT    /organizations/{id}         → OrganizationController@update
DELETE /organizations/{id}         → OrganizationController@destroy

GET    /users                      → UserController@index
GET    /users/{id}                 → UserController@show
GET    /users/{id}/edit            → UserController@edit
PUT    /users/{id}                 → UserController@update
POST   /users/{id}/avatar          → UserController@uploadAvatar
```

#### ファイル構成

```
app/Domains/OrganizationUser/
  Models/
    Organization.php
  Controllers/
    OrganizationController.php
    UserController.php
  Requests/
    StoreOrganizationRequest.php
    UpdateUserRequest.php
resources/views/domains/organization-user/
  organizations/index.blade.php
  organizations/create.blade.php
  organizations/show.blade.php
  organizations/edit.blade.php
  users/index.blade.php
  users/show.blade.php
  users/edit.blade.php
```

---

### Phase 1-2: Authentication

Laravel Breeze が生成するファイルをそのまま使用。追加:

```
app/Http/Middleware/AdminMiddleware.php
```

```php
// is_admin フラグを確認して /admin へのアクセスを制御
if (!Auth::user()->is_admin) {
    abort(403);
}
```

`bootstrap/app.php` にミドルウェアエイリアス登録:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias(['admin' => AdminMiddleware::class]);
})
```

---

## Phase 2: 横断基盤（直列）

### Phase 2: NotificationSystem

#### テーブル設計

**notifications**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| user_id | bigint FK | 受信者 |
| type | string | 'calendar_invite', 'task_assigned', 'message_received' 等 |
| title | string | |
| body | text nullable | |
| url | string nullable | リンク先 |
| read_at | timestamp nullable | |
| data | json nullable | 追加データ |
| timestamps | | |

#### サービスクラス

```php
// app/Domains/NotificationSystem/Services/NotificationService.php
class NotificationService {
    public function send(int $userId, string $type, string $title, string $body = '', string $url = '', array $data = []): void;
    public function markAsRead(int $notificationId, int $userId): void;
    public function getUnreadCount(int $userId): int;
    public function getRecent(int $userId, int $limit = 20): Collection;
}
```

#### ルート

```
GET    /notifications              → NotificationController@index
POST   /notifications/{id}/read   → NotificationController@markAsRead
GET    /notifications/unread-count → NotificationController@unreadCount  （JSON）
POST   /notifications/read-all    → NotificationController@markAllAsRead
```

#### ファイル構成

```
app/Domains/NotificationSystem/
  Models/
    Notification.php
  Services/
    NotificationService.php
  Controllers/
    NotificationController.php
resources/views/domains/notification/
  index.blade.php
resources/views/components/
  notification-bell.blade.php
```

---

## Phase 3: 並列実装グループ

Phase 2 完了後、以下のグループを**並列で**実装する。

| エージェント | 担当ドメイン |
|------------|------------|
| Agent-1 | CalendarManagement + Communication/Messaging |
| Agent-2 | Communication/Chat + FileManagement |
| Agent-3 | InformationSharing（掲示板 + ファイル共有） |
| Agent-4 | TaskWorkflow（タスク管理 + ワークフロー承認） |
| Agent-5 | ContactManagement + DailyReport + FacilityManagement |
| Agent-6 | DataManagement（WebDB + 全文検索）+ VisualCollaboration |
| Agent-7 | SystemAdministration |

---

## Phase 3-A: CalendarManagement

#### テーブル設計

**events**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| user_id | bigint FK | 作成者 |
| title | string | |
| description | text nullable | |
| location | string nullable | |
| start_at | datetime | |
| end_at | datetime | |
| all_day | boolean default false | |
| timestamps | | |

**event_attendees**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| event_id | bigint FK | |
| user_id | bigint FK | |
| status | enum('pending','accepted','declined') default 'pending' | |
| timestamps | | |

#### ルート

```
GET    /calendar                      → EventController@index        （月ビュー・Blade自前）
GET    /calendar/events/create        → EventController@create
POST   /calendar/events               → EventController@store
GET    /calendar/events/{id}          → EventController@show
GET    /calendar/events/{id}/edit     → EventController@edit
PUT    /calendar/events/{id}          → EventController@update
DELETE /calendar/events/{id}          → EventController@destroy
POST   /calendar/events/{id}/attend   → AttendeeController@respond
```

#### 月ビューの実装方針

Blade テンプレート内で PHP を使って月のグリッドを生成する。外部ライブラリは使用しない。
`?year=2026&month=10` のクエリパラメータで月を切り替える。

---

## Phase 3-A: Communication/Messaging

#### テーブル設計

**messages**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| sender_id | bigint FK users | |
| recipient_id | bigint FK users | |
| subject | string | |
| body | text | |
| parent_id | bigint nullable FK | 返信スレッド |
| read_at | timestamp nullable | |
| deleted_by_sender | boolean default false | |
| deleted_by_recipient | boolean default false | |
| timestamps | | |

#### ルート

```
GET    /messages                   → MessageController@inbox
GET    /messages/sent              → MessageController@sent
GET    /messages/create            → MessageController@create
POST   /messages                   → MessageController@store
GET    /messages/{id}              → MessageController@show
POST   /messages/{id}/reply        → MessageController@reply
DELETE /messages/{id}              → MessageController@destroy
```

---

## Phase 3-B: Communication/Chat

#### テーブル設計

**chat_groups**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| name | string | |
| created_by | bigint FK users | |
| timestamps | | |

**chat_group_members**
| カラム | 型 | 備考 |
|--------|-----|------|
| chat_group_id | bigint FK | |
| user_id | bigint FK | |
| last_read_at | timestamp nullable | |
| joined_at | timestamp | |

**chat_messages**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| chat_group_id | bigint FK | |
| user_id | bigint FK | 送信者 |
| body | text nullable | |
| file_path | string nullable | |
| file_name | string nullable | |
| timestamps | | |

#### ルート

```
GET    /chat                             → ChatController@index
GET    /chat/groups/create               → ChatController@createGroup
POST   /chat/groups                      → ChatController@storeGroup
GET    /chat/groups/{id}                 → ChatController@show
POST   /chat/groups/{id}/messages        → ChatController@sendMessage
GET    /chat/groups/{id}/messages        → ChatController@fetchMessages  （JSON, polling用）
POST   /chat/groups/{id}/read            → ChatController@markRead
GET    /chat/files/{id}/download         → ChatController@downloadFile
```

---

## Phase 3-B: FileManagement

#### テーブル設計

**file_folders**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| name | string | |
| parent_id | bigint nullable FK | |
| user_id | bigint FK | 作成者 |
| timestamps | | |

**files**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| folder_id | bigint nullable FK | |
| user_id | bigint FK | アップロード者 |
| name | string | 表示名 |
| original_name | string | 元ファイル名 |
| path | string | storage パス |
| mime_type | string | |
| size | bigint | bytes |
| version | int default 1 | |
| parent_file_id | bigint nullable FK | バージョン管理用（旧バージョン） |
| timestamps | | |

#### ルート

```
GET    /files                        → FileController@index
GET    /files/folders/create         → FolderController@create
POST   /files/folders                → FolderController@store
GET    /files/folders/{id}           → FileController@folderContents
POST   /files/upload                 → FileController@upload
GET    /files/{id}/download          → FileController@download
POST   /files/{id}/new-version       → FileController@uploadVersion
DELETE /files/{id}                   → FileController@destroy
```

---

## Phase 3-C: InformationSharing/BulletinBoard

#### テーブル設計

**bulletin_categories**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| name | string | |
| description | text nullable | |
| timestamps | | |

**bulletin_posts**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| category_id | bigint FK | |
| user_id | bigint FK | |
| title | string | |
| body | text | |
| is_pinned | boolean default false | |
| timestamps | | |

**bulletin_comments**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| post_id | bigint FK | |
| user_id | bigint FK | |
| body | text | |
| timestamps | | |

#### ルート

```
GET    /bulletin                          → BulletinController@index
GET    /bulletin/categories/{id}          → BulletinController@category
GET    /bulletin/posts/create             → BulletinController@create
POST   /bulletin/posts                    → BulletinController@store
GET    /bulletin/posts/{id}               → BulletinController@show
GET    /bulletin/posts/{id}/edit          → BulletinController@edit
PUT    /bulletin/posts/{id}               → BulletinController@update
DELETE /bulletin/posts/{id}               → BulletinController@destroy
POST   /bulletin/posts/{id}/comments      → CommentController@store
DELETE /bulletin/comments/{id}            → CommentController@destroy
```

---

## Phase 3-C: InformationSharing/FileSharing

#### テーブル設計

**shared_files**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| user_id | bigint FK | |
| name | string | |
| path | string | storage パス |
| size | bigint | |
| token | string unique | 共有リンクトークン |
| is_public | boolean default true | 公開/限定 |
| password | string nullable | bcrypt ハッシュ |
| expires_at | timestamp nullable | |
| download_count | int default 0 | |
| timestamps | | |

#### ルート

```
GET    /file-sharing                      → FileSharingController@index
GET    /file-sharing/create               → FileSharingController@create
POST   /file-sharing                      → FileSharingController@store
GET    /file-sharing/{id}                 → FileSharingController@show
DELETE /file-sharing/{id}                 → FileSharingController@destroy
GET    /share/{token}                     → PublicDownloadController@show     （認証不要）
POST   /share/{token}/download            → PublicDownloadController@download  （認証不要）
```

---

## Phase 3-D: TaskWorkflow/TaskManagement

#### テーブル設計

**task_boards**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| name | string | |
| user_id | bigint FK | オーナー |
| type | string default 'personal' | 'personal' or 'team' |
| timestamps | | |

**task_columns**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| board_id | bigint FK | |
| name | string | 'ToDo','進行中','完了' 等 |
| position | int | |
| timestamps | | |

**tasks**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| column_id | bigint FK | |
| title | string | |
| description | text nullable | |
| assignee_id | bigint nullable FK users | |
| priority | string default 'medium' | 'low','medium','high' |
| due_date | date nullable | |
| position | int | |
| timestamps | | |

**task_comments**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| task_id | bigint FK | |
| user_id | bigint FK | |
| body | text | |
| timestamps | | |

#### ルート

```
GET    /tasks                           → TaskBoardController@index
GET    /tasks/boards/create             → TaskBoardController@create
POST   /tasks/boards                    → TaskBoardController@store
GET    /tasks/boards/{id}               → TaskBoardController@show    （Kanbanビュー）
DELETE /tasks/boards/{id}               → TaskBoardController@destroy
POST   /tasks/boards/{id}/tasks         → TaskController@store
GET    /tasks/{id}                      → TaskController@show
GET    /tasks/{id}/edit                 → TaskController@edit
PUT    /tasks/{id}                      → TaskController@update
PUT    /tasks/{id}/move                 → TaskController@move          （カラム変更）
DELETE /tasks/{id}                      → TaskController@destroy
POST   /tasks/{id}/comments             → TaskCommentController@store
```

---

## Phase 3-D: TaskWorkflow/Workflow

#### テーブル設計

**workflow_templates**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| name | string | |
| description | text nullable | |
| fields | json | フィールド定義配列 `[{name, label, type, required}]` |
| created_by | bigint FK users | |
| timestamps | | |

**workflow_applications**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| template_id | bigint FK | |
| applicant_id | bigint FK users | |
| approver_id | bigint FK users | |
| status | string default 'draft' | 'draft','pending','approved','rejected' |
| form_data | json | フォームの入力値 |
| comment | text nullable | 承認コメント |
| submitted_at | timestamp nullable | |
| timestamps | | |

#### ルート

```
GET    /workflow/templates                        → WorkflowTemplateController@index
GET    /workflow/templates/create                 → WorkflowTemplateController@create
POST   /workflow/templates                        → WorkflowTemplateController@store
GET    /workflow/templates/{id}/edit              → WorkflowTemplateController@edit
PUT    /workflow/templates/{id}                   → WorkflowTemplateController@update
DELETE /workflow/templates/{id}                   → WorkflowTemplateController@destroy
GET    /workflow/applications                     → WorkflowApplicationController@index
GET    /workflow/applications/create/{templateId} → WorkflowApplicationController@create
POST   /workflow/applications                     → WorkflowApplicationController@store
GET    /workflow/applications/{id}                → WorkflowApplicationController@show
POST   /workflow/applications/{id}/approve        → WorkflowApplicationController@approve
POST   /workflow/applications/{id}/reject         → WorkflowApplicationController@reject
GET    /workflow/approvals                        → WorkflowApplicationController@approvals  （承認待ち一覧）
```

---

## Phase 3-E: ContactManagement

#### テーブル設計

**contact_groups**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| user_id | bigint FK | |
| name | string | |
| timestamps | | |

**contacts**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| user_id | bigint FK | 所有者 |
| group_id | bigint nullable FK | |
| last_name | string | |
| first_name | string | |
| email | string nullable | |
| phone | string nullable | |
| mobile | string nullable | |
| company | string nullable | |
| department | string nullable | |
| address | text nullable | |
| notes | text nullable | |
| timestamps | | |

#### ルート

```
GET    /contacts                   → ContactController@index
GET    /contacts/create            → ContactController@create
POST   /contacts                   → ContactController@store
GET    /contacts/{id}              → ContactController@show
GET    /contacts/{id}/edit         → ContactController@edit
PUT    /contacts/{id}              → ContactController@update
DELETE /contacts/{id}              → ContactController@destroy
POST   /contacts/import            → ContactController@import   （CSV）
```

---

## Phase 3-E: DailyReport

#### テーブル設計

**daily_reports**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| user_id | bigint FK | |
| report_date | date | |
| work_done | text | 今日の業務 |
| issues | text nullable | 課題・問題 |
| tomorrow_plan | text nullable | 明日の予定 |
| timestamps | | |

**daily_report_comments**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| report_id | bigint FK | |
| user_id | bigint FK | |
| body | text | |
| timestamps | | |

#### ルート

```
GET    /daily-reports                      → DailyReportController@index
GET    /daily-reports/create               → DailyReportController@create
POST   /daily-reports                      → DailyReportController@store
GET    /daily-reports/{id}                 → DailyReportController@show
GET    /daily-reports/{id}/edit            → DailyReportController@edit
PUT    /daily-reports/{id}                 → DailyReportController@update
DELETE /daily-reports/{id}                 → DailyReportController@destroy
POST   /daily-reports/{id}/comments        → DailyReportCommentController@store
```

---

## Phase 3-E: FacilityManagement

#### テーブル設計

**facilities**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| name | string | |
| location | string nullable | |
| capacity | int nullable | 収容人数 |
| description | text nullable | |
| is_active | boolean default true | |
| timestamps | | |

**facility_reservations**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| facility_id | bigint FK | |
| user_id | bigint FK | |
| title | string | 予約名 |
| start_at | datetime | |
| end_at | datetime | |
| description | text nullable | |
| status | string default 'confirmed' | 'confirmed','cancelled' |
| timestamps | | |

#### ルート

```
GET    /facilities                               → FacilityController@index
GET    /facilities/create                        → FacilityController@create
POST   /facilities                               → FacilityController@store
GET    /facilities/{id}                          → FacilityController@show    （カレンダー付き）
GET    /facilities/{id}/edit                     → FacilityController@edit
PUT    /facilities/{id}                          → FacilityController@update
DELETE /facilities/{id}                          → FacilityController@destroy
GET    /facilities/{id}/reservations/create      → ReservationController@create
POST   /facilities/{id}/reservations             → ReservationController@store
DELETE /facilities/reservations/{id}             → ReservationController@destroy
```

---

## Phase 3-F: DataManagement/Database

#### テーブル設計

**web_databases**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| name | string | |
| description | text nullable | |
| user_id | bigint FK | |
| timestamps | | |

**web_database_fields**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| database_id | bigint FK | |
| name | string | フィールドキー |
| label | string | 表示名 |
| type | string | 'text','number','date','select','boolean' |
| options | json nullable | select の選択肢 |
| required | boolean default false | |
| position | int | |
| timestamps | | |

**web_database_records**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| database_id | bigint FK | |
| data | json | フィールド値の KV ストア |
| created_by | bigint FK users | |
| timestamps | | |

#### ルート

```
GET    /databases                            → WebDatabaseController@index
GET    /databases/create                     → WebDatabaseController@create
POST   /databases                            → WebDatabaseController@store
GET    /databases/{id}                       → WebDatabaseController@show    （レコード一覧）
GET    /databases/{id}/edit                  → WebDatabaseController@edit
PUT    /databases/{id}                       → WebDatabaseController@update
DELETE /databases/{id}                       → WebDatabaseController@destroy
GET    /databases/{id}/records/create        → RecordController@create
POST   /databases/{id}/records               → RecordController@store
GET    /databases/{id}/records/{rid}/edit    → RecordController@edit
PUT    /databases/{id}/records/{rid}         → RecordController@update
DELETE /databases/{id}/records/{rid}         → RecordController@destroy
POST   /databases/{id}/import               → WebDatabaseController@import   （CSV）
```

---

## Phase 3-F: DataManagement/Search

#### 実装方針

- Elasticsearch 不使用。DB の LIKE 検索のみ
- `SearchService` が全ドメインを横断して検索

#### SearchService

```php
// app/Domains/DataManagement/Search/Services/SearchService.php
class SearchService {
    // 返却: [['domain'=>'bulletin','type'=>'post','id'=>1,'title'=>'...','url'=>'...'], ...]
    public function search(string $query, ?string $domain = null): array;
}
```

#### 検索対象

| ドメイン | 検索テーブル | 検索フィールド |
|---------|------------|-------------|
| BulletinBoard | bulletin_posts | title, body |
| TaskManagement | tasks | title, description |
| DailyReport | daily_reports | work_done, issues |
| ContactManagement | contacts | last_name, first_name, email, company |

#### ルート

```
GET    /search                     → SearchController@index
GET    /search/results             → SearchController@search   （?q=keyword&domain=optional）
```

---

## Phase 3-F: VisualCollaboration

#### テーブル設計

**visual_boards**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| name | string | |
| user_id | bigint FK | |
| template | string default 'blank' | 'blank','kpt','brainstorm','roadmap' |
| timestamps | | |

**visual_nodes**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| board_id | bigint FK | |
| type | string default 'sticky' | 'sticky','text','shape' |
| content | text nullable | |
| color | string default '#fef08a' | |
| x | int default 0 | グリッド列位置 |
| y | int default 0 | グリッド行位置 |
| width | int default 1 | グリッド幅 |
| height | int default 1 | グリッド高さ |
| timestamps | | |

**visual_edges**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| board_id | bigint FK | |
| source_node_id | bigint FK | |
| target_node_id | bigint FK | |
| label | string nullable | |
| timestamps | | |

#### ルート

```
GET    /visual-boards                        → VisualBoardController@index
GET    /visual-boards/create                 → VisualBoardController@create
POST   /visual-boards                        → VisualBoardController@store
GET    /visual-boards/{id}                   → VisualBoardController@show    （編集画面）
PUT    /visual-boards/{id}                   → VisualBoardController@update
DELETE /visual-boards/{id}                   → VisualBoardController@destroy
POST   /visual-boards/{id}/nodes             → NodeController@store
PUT    /visual-boards/{id}/nodes/{nid}       → NodeController@update
DELETE /visual-boards/{id}/nodes/{nid}       → NodeController@destroy
POST   /visual-boards/{id}/edges             → EdgeController@store
DELETE /visual-boards/{id}/edges/{eid}       → EdgeController@destroy
```

---

## Phase 3-G: SystemAdministration

#### テーブル設計

**system_settings**
| カラム | 型 | 備考 |
|--------|-----|------|
| id | bigint PK | |
| key | string unique | |
| value | text nullable | |
| timestamps | | |

#### ルート（/admin プレフィックス、`admin` ミドルウェア必須）

```
GET    /admin                          → Admin\DashboardController@index
GET    /admin/users                    → Admin\UserController@index
GET    /admin/users/{id}/edit          → Admin\UserController@edit
PUT    /admin/users/{id}               → Admin\UserController@update
POST   /admin/users/{id}/toggle        → Admin\UserController@toggle     （有効化/停止）
GET    /admin/organizations            → Admin\OrganizationController@index
GET    /admin/settings                 → Admin\SettingController@index
POST   /admin/settings                 → Admin\SettingController@update
POST   /admin/demo-data                → Admin\DemoDataController@generate
```

---

## 共通実装ルール（全エージェント共通）

### ディレクトリ規約

1. コントローラ: `app/Domains/{Domain}/Controllers/`
2. モデル: `app/Domains/{Domain}/Models/`
3. Blade ビュー: `resources/views/domains/{domain}/`
4. 全ビューで `@extends('layouts.app')` 使用
5. Form Request バリデーション必須
6. `auth` ミドルウェアを全ルートに適用（`/share/{token}` 等の公開ルートを除く）

### 通知の送出方法

```php
use App\Domains\NotificationSystem\Services\NotificationService;

// コントローラ内で使用
app(NotificationService::class)->send(
    userId: $targetUser->id,
    type: 'task_assigned',
    title: 'タスクが割り当てられました',
    body: $task->title,
    url: route('tasks.show', $task),
);
```

### Tailwind CSS クラス統一指針

```html
<!-- テーブル -->
<table class="min-w-full divide-y divide-gray-200">
  <thead class="bg-gray-50">
    <tr>
      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">...</th>
    </tr>
  </thead>
</table>

<!-- フォーム input -->
<input class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

<!-- Primary ボタン -->
<button class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">

<!-- Danger ボタン -->
<button class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 text-sm font-medium">

<!-- カード -->
<div class="bg-white shadow rounded-lg p-6">

<!-- ページタイトル -->
<h1 class="text-2xl font-bold text-gray-900 mb-6">
```

### ユーザー参照

全ドメインで `App\Models\User`（Breeze デフォルト）を使用する。
OrganizationUser ドメインのマイグレーションが `users` テーブルを拡張する。

### マイグレーション命名規則

```
YYYY_MM_DD_HHMMSS_create_{table_name}_table.php
```

---

## 各ドメインの完了チェックリスト

- [ ] マイグレーション作成・実行済み（`php artisan migrate`）
- [ ] モデル作成（リレーション定義含む）
- [ ] コントローラ全アクション実装
- [ ] Form Request バリデーション
- [ ] Blade ビュー（index/create/show/edit）
- [ ] ルート登録（`routes/web.php`）
- [ ] ナビゲーションリンクの動作確認（500 エラーなし）
