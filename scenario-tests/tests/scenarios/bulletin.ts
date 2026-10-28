import { Page } from '@playwright/test';
import { rand } from '../users';
import { ts } from '../helpers';

const CATEGORIES = ['1', '2', '3', '4'];

export async function bulletinBrowse(page: Page): Promise<void> {
  console.log(`[INFO][bulletin] bulletinBrowse: start`);
  await page.goto('/bulletin');
  await page.waitForLoadState('domcontentloaded');
  const links = page.locator('a[href*="/bulletin/posts/"]');
  const count = await links.count();
  console.log(`[INFO][bulletin] bulletinBrowse: found ${count} posts`);
  if (count > 0) {
    await links.nth(rand([...Array(Math.min(count, 5)).keys()])).click();
    await page.waitForLoadState('domcontentloaded');
    console.log(`[INFO][bulletin] bulletinBrowse: opened post`);
  }
}

export async function bulletinPost(page: Page): Promise<void> {
  console.log(`[INFO][bulletin] bulletinPost: start`);
  await page.goto('/bulletin/posts/create');
  await page.waitForLoadState('domcontentloaded');
  await page.fill('input[name="title"]', `テスト投稿 ${ts()}`);
  await page.fill('textarea[name="body"]', `シナリオテストによる投稿 ${new Date().toISOString()}`);
  const catSel = page.locator('select[name="category_id"]');
  if (await catSel.isVisible({ timeout: 2000 }).catch(() => false)) {
    await catSel.selectOption(rand(CATEGORIES));
  }
  await page.click('button[type="submit"]');
  await page.waitForLoadState('domcontentloaded');
  console.log(`[INFO][bulletin] bulletinPost: submitted`);
}

export async function bulletinComment(page: Page): Promise<void> {
  console.log(`[INFO][bulletin] bulletinComment: start`);
  await page.goto('/bulletin');
  await page.waitForLoadState('domcontentloaded');
  const links = page.locator('a[href*="/bulletin/posts/"]');
  const count = await links.count();
  if (count === 0) {
    console.log(`[INFO][bulletin] bulletinComment: no posts found, skip`);
    return;
  }
  await links.first().click();
  await page.waitForLoadState('domcontentloaded');
  const textarea = page.locator('textarea[name="body"]').first();
  if (await textarea.isVisible({ timeout: 2000 }).catch(() => false)) {
    await textarea.fill(`コメント ${ts()}`);
    await page.click('button[type="submit"]');
    await page.waitForLoadState('domcontentloaded');
    console.log(`[INFO][bulletin] bulletinComment: submitted`);
  } else {
    console.log(`[INFO][bulletin] bulletinComment: comment form not found`);
  }
}
