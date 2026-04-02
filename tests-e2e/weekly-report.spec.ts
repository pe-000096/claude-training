import { test, expect } from '@playwright/test';
import { execSync } from 'child_process';
import { dirname, resolve } from 'path';
import { fileURLToPath } from 'url';

const projectRoot = resolve(dirname(fileURLToPath(import.meta.url)), '..');

test.describe('週報管理システム E2E テスト', () => {

  test.beforeEach(() => {
    execSync('php artisan migrate:fresh --seed', { cwd: projectRoot, stdio: 'ignore' });
  });

  test('週報の作成 → 提出 → 承認フローを確認', async ({ page }) => {
    // 1. 一覧ページを表示
    await page.goto('/reports');
    await expect(page.locator('h2', { hasText: '週報一覧' })).toBeVisible();

    // 統計カードが表示されている
    await expect(page.locator('.stat-card-draft')).toBeVisible();
    await expect(page.locator('.stat-card-submitted')).toBeVisible();
    await expect(page.locator('.stat-card-approved')).toBeVisible();

    // 2. 新規作成ページへ遷移
    await page.click('a[href="/reports/create"]');
    await expect(page.locator('h2', { hasText: '週報を新規作成' })).toBeVisible();

    // 3. フォームに入力して作成
    await page.fill('#author_name', 'デモ太郎');
    await page.fill('#week_start', '2026-03-30');
    await page.fill('#content', '## 今週の実績\n- Playwright デモを実施\n- E2Eテスト環境を構築\n\n## 来週の予定\n- テスト自動化を推進');
    await page.selectOption('#status', 'draft');
    await page.click('button[type="submit"]');

    // 一覧に戻り、作成した週報が表示される
    await expect(page.locator('td', { hasText: 'デモ太郎' }).first()).toBeVisible();

    // 4. 詳細ページへ遷移
    const row = page.locator('tr', { hasText: 'デモ太郎' }).first();
    await row.locator('a', { hasText: '詳細' }).click();
    await expect(page.locator('h2', { hasText: 'デモ太郎 の週報' })).toBeVisible();
    await expect(page.locator('.status-draft')).toBeVisible();

    // 5. 提出する
    page.on('dialog', dialog => dialog.accept());
    await page.click('.btn-submit');
    await expect(page.locator('.status-submitted')).toBeVisible();

    // 6. 承認する
    await page.click('.btn-approve');
    await expect(page.locator('.status-approved')).toBeVisible();
  });

});
