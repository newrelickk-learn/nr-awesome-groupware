import { Page } from '@playwright/test';
import { ts } from '../helpers';

export async function taskBrowse(page: Page): Promise<void> {
  console.log(`[INFO][tasks] taskBrowse: start`);
  await page.goto('/tasks');
  await page.waitForLoadState('domcontentloaded');
  const links = page.locator('a[href*="/tasks/boards/"]');
  const count = await links.count();
  console.log(`[INFO][tasks] taskBrowse: found ${count} boards`);
  if (count > 0) {
    await links.first().click();
    await page.waitForLoadState('domcontentloaded');
    console.log(`[INFO][tasks] taskBrowse: opened board`);
  }
}

export async function taskCreate(page: Page): Promise<void> {
  console.log(`[INFO][tasks] taskCreate: start`);
  await page.goto('/tasks');
  await page.waitForLoadState('domcontentloaded');
  const boardLinks = page.locator('a[href*="/tasks/boards/"]');
  const count = await boardLinks.count();
  if (count === 0) {
    console.log(`[INFO][tasks] taskCreate: no boards, creating one`);
    await page.goto('/tasks/boards/create');
    await page.waitForLoadState('domcontentloaded');
    const nameInput = page.locator('input[name="name"]');
    if (await nameInput.isVisible({ timeout: 2000 }).catch(() => false)) {
      await nameInput.fill(`テストボード ${ts()}`);
      await page.click('button[type="submit"]');
      await page.waitForLoadState('domcontentloaded');
      console.log(`[INFO][tasks] taskCreate: board created`);
    }
    return;
  }
  await boardLinks.first().click();
  await page.waitForLoadState('domcontentloaded');
  const addBtn = page.locator('button:has-text("タスク"), button:has-text("追加"), a:has-text("タスクを追加")').first();
  if (await addBtn.isVisible({ timeout: 2000 }).catch(() => false)) {
    await addBtn.click();
    await page.waitForLoadState('domcontentloaded');
    const titleInput = page.locator('input[name="title"]').first();
    if (await titleInput.isVisible({ timeout: 2000 }).catch(() => false)) {
      await titleInput.fill(`タスク ${ts()}`);
      await page.click('button[type="submit"]');
      await page.waitForLoadState('domcontentloaded');
      console.log(`[INFO][tasks] taskCreate: task created`);
    }
  } else {
    console.log(`[INFO][tasks] taskCreate: add button not found`);
  }
}
