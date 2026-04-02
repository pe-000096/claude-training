# CLAUDE.md

このファイルは Claude Code がプロジェクトを理解するためのガイドです。

## プロジェクト概要

週報管理システム。社内メンバーが週次の業務報告を作成・提出・承認するための Web アプリケーション。

## 技術スタック

- フレームワーク: Laravel 12.x (PHP 8.2+)
- データベース: SQLite
- テスト: PHPUnit (Laravel 標準)
- E2Eテスト: Playwright
- テンプレート: Blade

## ディレクトリ構成

- `app/Models/` - Eloquent モデル
- `app/Http/Controllers/` - コントローラー
- `resources/views/reports/` - Blade テンプレート（一覧・詳細・作成・編集）
- `routes/web.php` - ルーティング定義
- `database/migrations/` - マイグレーション
- `database/seeders/` - サンプルデータ
- `tests/Feature/` - フィーチャーテスト

## コマンド

- テスト実行: `php artisan test`
- 単一テスト: `php artisan test --filter=一覧ページが表示される`
- マイグレーション: `php artisan migrate`
- シード実行: `php artisan db:seed`
- ローカル起動: `php artisan serve`

## データモデル

### WeeklyReport（週報）

| カラム | 型 | 説明 |
|--------|-----|------|
| id | bigint | 主キー |
| author_name | string | 報告者名 |
| week_start | date | 対象週の開始日 |
| content | text | 週報の本文 |
| status | string | draft / submitted / approved |

## ルーティング

| メソッド | パス | 説明 |
|---------|------|------|
| GET | /reports | 週報一覧 |
| GET | /reports/create | 新規作成フォーム |
| POST | /reports | 週報を作成 |
| GET | /reports/{id} | 週報の詳細 |
| GET | /reports/{id}/edit | 編集フォーム |
| PUT | /reports/{id} | 週報を更新 |
| GET | /reports/{id}/delete | 週報を削除 |

## コーディング規約

- コントローラーは1リソース1ファイル
- ビューは `resources/views/reports/` にまとめる
- 新しいルートは `routes/web.php` に追記すること

## ハンズオン タスク（研修用）

### Task 1：改行バグの修正

**現象**: 週報の詳細画面（`/reports/{id}`）で、内容が改行されず `\n` がそのまま文字として表示される。

**プロンプト例**:
```
週報の詳細画面で内容の \n がそのまま表示されるバグを直して
変更した内容を一覧で見せて
テストを実行して
この変更をコミットして。メッセージも考えて
```

**ヒント**: 原因はデータを保存している箇所にある。どのファイルが怪しいか聞いてみよう。

---

### Task 2：ページネーション追加

**目的**: 週報一覧が増えたとき 10 件ずつ表示されるようにする。

**プロンプト例**:
```
週報一覧が増えたとき見づらくなる。10件ずつページネーションを追加して
```

**変更されるファイル**: `WeeklyReportController.php`（index メソッド）、`index.blade.php`

---

### Task 3：バリデーション追加

**目的**: 新規作成・編集フォームで空のまま送信できてしまうのを防ぐ。エラーメッセージをフォームに表示する。

**プロンプト例**:
```
週報の新規作成・編集フォームで、報告者名と内容が空のまま送信できてしまう。
必須チェックを追加して、エラーメッセージもフォームに表示して
```

**変更されるファイル**: `WeeklyReportController.php`、`create.blade.php`、`edit.blade.php`

---

### ★ ボーナスタスク：検索・フィルタ機能

**目的**: 一覧画面に報告者名・ステータスで絞り込める検索フォームを追加する。

**プロンプト例**:
```
一覧画面に、報告者名とステータスで絞り込める検索フォームを追加して。
URLパラメータ（?author=田中&status=draft）で絞り込む形にして
```

**変更されるファイル**: `WeeklyReportController.php`（index メソッド）、`index.blade.php`
