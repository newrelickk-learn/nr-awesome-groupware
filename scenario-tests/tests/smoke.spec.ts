/**
 * スモークテスト: ログインが通るか確認するだけ
 */
import { test, expect } from '@playwright/test';

test('ログインできる', async ({ page }) => {
  await page.goto('/login');
  console.log('current URL:', page.url());
  console.log('title:', await page.title());

  await page.fill('input[name="email"]', 'hanako.tanaka@email.demo.nrkk.technology');
  await page.fill('input[name="password"]', 'password');
  await page.click('button[type="submit"]');

  await page.waitForURL('**/dashboard', { timeout: 15000 });
  console.log('ログイン成功:', page.url());
  expect(page.url()).toContain('dashboard');
});
