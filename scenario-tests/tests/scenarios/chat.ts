import { Page } from '@playwright/test';
import { ts } from '../helpers';

export async function chatBrowse(page: Page): Promise<void> {
  await page.goto('/chat');
  await page.waitForLoadState('domcontentloaded');
  const links = page.locator('a[href*="/chat/groups/"]');
  const count = await links.count();
  if (count > 0) {
    await links.first().click();
    await page.waitForLoadState('domcontentloaded');
  }
}

export async function chatSendMessage(page: Page): Promise<void> {
  await page.goto('/chat');
  await page.waitForLoadState('domcontentloaded');
  const links = page.locator('a[href*="/chat/groups/"]');
  const count = await links.count();
  if (count === 0) return;
  await links.first().click();
  await page.waitForLoadState('domcontentloaded');
  const msgInput = page.locator('input[name="message"], textarea[name="message"]').first();
  if (await msgInput.isVisible({ timeout: 2000 }).catch(() => false)) {
    await msgInput.fill(`チャットメッセージ ${ts()}`);
    await page.click('button[type="submit"]');
    await page.waitForLoadState('domcontentloaded');
  }
}

export async function chatCreateGroup(page: Page): Promise<void> {
  await page.goto('/chat/groups/create');
  await page.waitForLoadState('domcontentloaded');
  const nameInput = page.locator('input[name="name"]');
  if (await nameInput.isVisible({ timeout: 2000 }).catch(() => false)) {
    await nameInput.fill(`テストグループ ${ts()}`);
    // メンバー選択（チェックボックスが存在する場合）
    const checkboxes = page.locator('input[type="checkbox"][name*="member"]');
    const cbCount = await checkboxes.count();
    if (cbCount > 0) {
      await checkboxes.first().check();
    }
    await page.click('button[type="submit"]');
    await page.waitForLoadState('domcontentloaded');
  }
}
