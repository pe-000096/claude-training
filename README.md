# 週報システム（Claude Code ハンズオン用）

社内の週報管理システムの Web アプリケーションです。
Claude Code の研修ハンズオンで使用するサンプルプロジェクトです。

---

## 事前準備

以下がインストールされていることを確認してください。

```bash
php --version   # 8.2 以上
composer --version
git --version
```

PHP / Composer が入っていない場合は周りに声をかけてください。

---

## Step 1：リポジトリをクローン

**macOS / Linux：**

```bash
git clone https://github.com/pe-000096/claude-training.git
cd claude-training
```

**Windows（PowerShell）：**

```powershell
git clone https://github.com/pe-000096/claude-training.git
cd claude-training
```

---

## Step 2：セットアップ

**macOS / Linux：**

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
```

**Windows（PowerShell）：**

```powershell
composer install
cp .env.example .env
php artisan key:generate
New-Item database\database.sqlite
php artisan migrate --seed
```

各コマンドの意味：

| コマンド | 内容 |
|---|---|
| `composer install` | PHP パッケージをインストール |
| `cp .env.example .env` | 設定ファイルを作成 |
| `php artisan key:generate` | 暗号化キーを生成して `.env` に書き込む |
| `touch database/database.sqlite` | SQLite のデータベースファイルを作成 |
| `php artisan migrate --seed` | テーブル作成 ＋ サンプルデータ投入 |

---

## Step 3：動作確認

```bash
php artisan serve
```

ブラウザで http://localhost:8000 を開き、週報一覧が表示されれば成功です。

確認できたら `Ctrl+C` でサーバーを停止してください。

---

## Step 4：テスト実行

```bash
php artisan test
```

`10 passed` と表示されれば OK です。

---

## Step 5：Claude Code を起動

```bash
claude
```

これでハンズオンの準備完了です。

---

## プロジェクト構成

```
app/
├── Models/
│   ├── WeeklyReport.php            週報モデル
│   ├── Like.php                    いいねモデル
│   ├── Comment.php                 コメントモデル
│   └── ActivityLog.php             アクティビティログモデル
└── Http/Controllers/
    ├── WeeklyReportController.php  管理者用コントローラー
    ├── UserReportController.php    一般ユーザー用コントローラー
    ├── FeedController.php          みんなの週報コントローラー
    ├── LikeController.php          いいねコントローラー
    └── CommentController.php       コメントコントローラー

resources/views/
├── reports/                        管理者画面
│   ├── layout.blade.php            共通レイアウト
│   ├── index.blade.php             週報一覧
│   ├── show.blade.php              詳細
│   ├── create.blade.php            新規作成
│   ├── edit.blade.php              編集
│   └── activities.blade.php        アクティビティログ
├── user/                           一般ユーザー画面
│   ├── layout.blade.php            共通レイアウト
│   ├── index.blade.php             マイ週報一覧
│   ├── show.blade.php              詳細
│   ├── create.blade.php            新規作成
│   └── edit.blade.php              編集
├── feed/                           みんなの週報
│   ├── index.blade.php             一覧
│   └── show.blade.php              詳細
└── errors/                         カスタムエラーページ
    ├── 404.blade.php
    ├── 500.blade.php
    └── 403.blade.php

routes/
└── web.php                         ルーティング

tests/Feature/
└── WeeklyReportTest.php            テスト

database/
├── migrations/                     テーブル定義
└── seeders/
    └── WeeklyReportSeeder.php      サンプルデータ
```

## コマンド一覧

| コマンド | 内容 |
|---|---|
| `php artisan serve` | ローカルサーバー起動（http://localhost:8000） |
| `php artisan test` | テスト実行 |
| `php artisan migrate:fresh --seed` | DB リセット ＋ サンプルデータ再投入 |
