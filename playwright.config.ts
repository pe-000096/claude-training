import { defineConfig } from '@playwright/test';

export default defineConfig({
  testDir: './tests-e2e',
  timeout: 30_000,
  use: {
    baseURL: 'http://localhost:8000',
    // デモ用：ブラウザを表示して操作をゆっくり見せる
    headless: false,
    launchOptions: {
      slowMo: 500,
    },
    viewport: { width: 1280, height: 720 },
    screenshot: 'off',
  },
  // デモ用なので並列実行しない
  workers: 1,
});
