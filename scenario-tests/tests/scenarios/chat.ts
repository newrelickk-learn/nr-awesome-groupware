import { Page } from '@playwright/test';
import { ts } from '../helpers';

export async function chatBrowse(page: Page): Promise<void> {
  console.log(`[INFO][chat] chatBrowse: start`);
  await page.goto('/chat');
  await page.waitForLoadState('domcontentloaded');
  const links = page.locator('a[href*="/chat/groups/"]');
  const count = await links.count();
  console.log(`[INFO][chat] chatBrowse: found ${count} groups`);
  if (count > 0) {
    await links.first().click();
    await page.waitForLoadState('domcontentloaded');
    console.log(`[INFO][chat] chatBrowse: opened group`);
  }
}

export async function chatSendMessage(page: Page): Promise<void> {
  console.log(`[INFO][chat] chatSendMessage: start`);
  await page.goto('/chat');
  await page.waitForLoadState('domcontentloaded');
  const links = page.locator('a[href*="/chat/groups/"]');
  const count = await links.count();
  if (count === 0) {
    console.log(`[INFO][chat] chatSendMessage: no groups found, skip`);
    return;
  }
  await links.first().click();
  await page.waitForLoadState('domcontentloaded');
  const msgInput = page.locator('input[name="message"], textarea[name="message"]').first();
  if (await msgInput.isVisible({ timeout: 2000 }).catch(() => false)) {
    await msgInput.fill(`チャットメッセージ ${ts()}`);
    await page.click('button[type="submit"]');
    await page.waitForLoadState('domcontentloaded');
    console.log(`[INFO][chat] chatSendMessage: sent`);
  } else {
    console.log(`[INFO][chat] chatSendMessage: input not found`);
  }
}

export async function chatCreateGroup(page: Page): Promise<void> {
  console.log(`[INFO][chat] chatCreateGroup: start`);
  await page.goto('/chat/groups/create');
  await page.waitForLoadState('domcontentloaded');
  const nameInput = page.locator('input[name="name"]');
  if (await nameInput.isVisible({ timeout: 2000 }).catch(() => false)) {
    await nameInput.fill(`テストグループ ${ts()}`);
    const checkboxes = page.locator('input[type="checkbox"][name*="member"]');
    const cbCount = await checkboxes.count();
    if (cbCount > 0) {
      await checkboxes.first().check();
    }
    await page.click('button[type="submit"]');
    await page.waitForLoadState('domcontentloaded');
    console.log(`[INFO][chat] chatCreateGroup: created`);
  } else {
    console.log(`[INFO][chat] chatCreateGroup: form not found`);
  }
}
