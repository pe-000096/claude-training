# E2Eテスト カバレッジ一覧

全画面・全コンポーネントのテストカバレッジ状況。

**凡例**: ✅ カバー済み / ❌ 未カバー

## 管理画面 (`/reports`)

| 画面 | コンポーネント / 操作 | テストケース | 状態 |
|------|----------------------|-------------|------|
| 一覧 `/reports` | 統計カード（draft/submitted/approved） | 作成→提出→承認フロー内で検証 | ✅ |
| 一覧 `/reports` | テーブル表示（報告者・対象週・ステータス・更新日時） | 作成後に一覧で確認 | ✅ |
| 一覧 `/reports` | 詳細リンク | 作成→提出→承認フロー内で検証 | ✅ |
| 一覧 `/reports` | 編集リンク | 編集フローで検証 | ✅ |
| 一覧 `/reports` | 削除リンク + 確認ダイアログ | 削除フローで検証 | ✅ |
| 新規作成 `/reports/create` | フォーム表示（報告者名・対象週・内容・ステータス） | 作成→提出→承認フロー内で検証 | ✅ |
| 新規作成 `/reports/create` | フォーム送信 → 一覧にリダイレクト | 作成→提出→承認フロー内で検証 | ✅ |
| 新規作成 `/reports/create` | バリデーションエラー表示 | — | ❌ |
| 詳細 `/reports/{id}` | 報告者名・対象週・ステータス表示 | 作成→提出→承認フロー内で検証 | ✅ |
| 詳細 `/reports/{id}` | 本文表示（改行反映） | — | ❌ |
| 詳細 `/reports/{id}` | 提出ボタン（draft時のみ表示） | 作成→提出→承認フロー内で検証 | ✅ |
| 詳細 `/reports/{id}` | 承認ボタン（submitted時のみ表示） | 作成→提出→承認フロー内で検証 | ✅ |
| 詳細 `/reports/{id}` | いいねボタン + カウント | — | ❌ |
| 詳細 `/reports/{id}` | コメント一覧 + 投稿フォーム | — | ❌ |
| 編集 `/reports/{id}/edit` | フォーム表示（既存値がセット済み） | 編集フローで検証 | ✅ |
| 編集 `/reports/{id}/edit` | フォーム送信 → 詳細にリダイレクト | 編集フローで検証 | ✅ |
| アクティビティ `/reports/activities` | アクティビティログ一覧 | — | ❌ |

## ユーザー画面 (`/my`)

| 画面 | コンポーネント / 操作 | テストケース | 状態 |
|------|----------------------|-------------|------|
| 一覧 `/my` | 自分の週報のみ表示 | — | ❌ |
| 一覧 `/my` | 下書きのみ編集リンク表示 | — | ❌ |
| 新規作成 `/my/create` | フォーム表示（報告者名は自動設定） | — | ❌ |
| 新規作成 `/my/create` | フォーム送信 → 一覧にリダイレクト | — | ❌ |
| 詳細 `/my/{id}` | 報告者名・対象週・ステータス表示 | — | ❌ |
| 詳細 `/my/{id}` | 提出ボタン（draft時のみ） | — | ❌ |
| 詳細 `/my/{id}` | 提出後は編集不可 | — | ❌ |
| 編集 `/my/{id}/edit` | フォーム表示 + 送信 | — | ❌ |

## フィード (`/feed`)

| 画面 | コンポーネント / 操作 | テストケース | 状態 |
|------|----------------------|-------------|------|
| 一覧 `/feed` | submitted/approvedのみ表示（draftは非表示） | — | ❌ |
| 詳細 `/feed/{id}` | 公開レポート表示 | — | ❌ |
| 詳細 `/feed/{id}` | draftへのアクセスは404 | — | ❌ |

## 共通機能

| 機能 | コンポーネント / 操作 | テストケース | 状態 |
|------|----------------------|-------------|------|
| ユーザー切り替え | `/switch-user` でセッション切替 | — | ❌ |
| いいね | トグル（追加/解除） | — | ❌ |
| コメント | 投稿 + 一覧表示 | — | ❌ |
| ナビゲーション | 各画面間の遷移 | — | ❌ |

---

## テストケースの作り方

### 基本構造

```typescript
import { test, expect } from '@playwright/test';
import { execSync } from 'child_process';
import { dirname, resolve } from 'path';
import { fileURLToPath } from 'url';

const projectRoot = resolve(dirname(fileURLToPath(import.meta.url)), '..');

test.describe('テストグループ名', () => {

  // テストごとにDBを初期化（クリーンな状態で開始）
  test.beforeEach(() => {
    execSync('php artisan migrate:fresh --seed', { cwd: projectRoot, stdio: 'ignore' });
  });

  test('テスト名', async ({ page }) => {
    // テストコード
  });
});
```

### 例: ユーザー画面の作成→提出フロー

```typescript
test('ユーザーが週報を作成して提出する', async ({ page }) => {
  // ユーザーを切り替え
  await page.goto('/switch-user?name=テストユーザー&redirect=/my');

  // 新規作成
  await page.click('a[href="/my/create"]');
  await page.fill('#week_start', '2026-03-30');
  await page.fill('#content', '今週の内容');
  await page.click('button[type="submit"]');

  // 一覧で確認
  await expect(page.locator('td', { hasText: 'テストユーザー' })).toBeVisible();

  // 詳細→提出
  const row = page.locator('tr', { hasText: 'テストユーザー' }).first();
  await row.locator('a', { hasText: '詳細' }).click();
  page.on('dialog', dialog => dialog.accept());
  await page.click('.btn-submit');
  await expect(page.locator('.status-submitted')).toBeVisible();
});
```

### 例: いいねトグル

```typescript
test('いいねボタンをトグルできる', async ({ page }) => {
  // シードデータの最初のレポートを開く
  await page.goto('/reports');
  await page.locator('tr').nth(1).locator('a', { hasText: '詳細' }).click();

  // いいねボタンをクリック
  await page.click('button:has-text("いいね")');
  await expect(page.locator('button:has-text("1 いいね")')).toBeVisible();

  // もう一度クリックで解除
  await page.click('button:has-text("いいね")');
  await expect(page.locator('button:has-text("いいね")')).toBeVisible();
});
```

### よく使うパターン

| パターン | コード例 |
|---------|---------|
| ページ遷移 | `await page.goto('/reports')` |
| リンククリック | `await page.click('a[href="/reports/create"]')` |
| フォーム入力 | `await page.fill('#field_id', '値')` |
| セレクトボックス | `await page.selectOption('#status', 'draft')` |
| 要素の存在確認 | `await expect(page.locator('.class')).toBeVisible()` |
| テキスト確認 | `await expect(page.locator('h2', { hasText: 'テキスト' })).toBeVisible()` |
| 確認ダイアログ承認 | `page.on('dialog', dialog => dialog.accept())` |
| 行数の確認 | `await expect(page.locator('tbody tr')).toHaveCount(N)` |
