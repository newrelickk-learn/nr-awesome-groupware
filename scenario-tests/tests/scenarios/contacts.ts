import { Page } from '@playwright/test';
import { ts } from '../helpers';

export async function contactsBrowse(page: Page): Promise<void> {
  console.log(`[INFO][contacts] contactsBrowse: start`);
  await page.goto('/contacts');
  await page.waitForLoadState('domcontentloaded');
  const links = page.locator('a[href*="/contacts/"]');
  const count = await links.count();
  console.log(`[INFO][contacts] contactsBrowse: found ${count} contacts`);
  if (count > 0) {
    await links.first().click();
    await page.waitForLoadState('domcontentloaded');
    console.log(`[INFO][contacts] contactsBrowse: opened contact`);
  }
}

export async function contactCreate(page: Page): Promise<void> {
  console.log(`[INFO][contacts] contactCreate: start`);
  await page.goto('/contacts/create');
  await page.waitForLoadState('domcontentloaded');
  const nameInput = page.locator('input[name="name"]');
  if (await nameInput.isVisible({ timeout: 2000 }).catch(() => false)) {
    await nameInput.fill(`テスト連絡先 ${ts()}`);
  }
  const emailInput = page.locator('input[name="email"]');
  if (await emailInput.isVisible({ timeout: 2000 }).catch(() => false)) {
    await emailInput.fill(`test-${Date.now()}@example.com`);
  }
  await page.click('button[type="submit"]');
  await page.waitForLoadState('domcontentloaded');
  console.log(`[INFO][contacts] contactCreate: submitted`);
}
