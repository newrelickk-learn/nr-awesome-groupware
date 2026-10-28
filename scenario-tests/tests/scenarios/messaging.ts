import { Page } from '@playwright/test';
import { ts } from '../helpers';

export async function messageInbox(page: Page): Promise<void> {
  console.log(`[INFO][messaging] messageInbox: start`);
  await page.goto('/messages');
  await page.waitForLoadState('domcontentloaded');
  const links = page.locator('a[href*="/messages/"]');
  const count = await links.count();
  console.log(`[INFO][messaging] messageInbox: found ${count} messages`);
  if (count > 0) {
    await links.first().click();
    await page.waitForLoadState('domcontentloaded');
    console.log(`[INFO][messaging] messageInbox: opened message`);
  }
}

export async function messageSend(page: Page): Promise<void> {
  console.log(`[INFO][messaging] messageSend: start`);
  await page.goto('/messages/create');
  await page.waitForLoadState('domcontentloaded');
  const recipientSel = page.locator('select[name="recipient_id"]');
  if (await recipientSel.isVisible({ timeout: 2000 }).catch(() => false)) {
    const opts = await recipientSel.locator('option').allTextContents();
    if (opts.length > 1) {
      await recipientSel.selectOption({ index: 1 });
    }
  }
  const titleInput = page.locator('input[name="title"]');
  if (await titleInput.isVisible({ timeout: 2000 }).catch(() => false)) {
    await titleInput.fill(`テストメッセージ ${ts()}`);
  }
  const bodyTa = page.locator('textarea[name="body"]');
  if (await bodyTa.isVisible({ timeout: 2000 }).catch(() => false)) {
    await bodyTa.fill(`シナリオテストからのメッセージ ${new Date().toISOString()}`);
  }
  await page.click('button[type="submit"]');
  await page.waitForLoadState('domcontentloaded');
  console.log(`[INFO][messaging] messageSend: submitted`);
}
