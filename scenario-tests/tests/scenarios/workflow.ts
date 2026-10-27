import { Page } from '@playwright/test';
import { ts } from '../helpers';

export async function workflowBrowse(page: Page): Promise<void> {
  await page.goto('/workflow/applications');
  await page.waitForLoadState('domcontentloaded');
  const links = page.locator('a[href*="/workflow/applications/"]');
  const count = await links.count();
  if (count > 0) {
    await links.first().click();
    await page.waitForLoadState('domcontentloaded');
  }
}

export async function workflowApply(page: Page): Promise<void> {
  await page.goto('/workflow/templates');
  await page.waitForLoadState('domcontentloaded');
  // 申請作成リンクを探す
  const applyLink = page.locator('a[href*="/workflow/applications/create/"]').first();
  if (await applyLink.isVisible({ timeout: 2000 }).catch(() => false)) {
    await applyLink.click();
    await page.waitForLoadState('domcontentloaded');
    const titleInput = page.locator('input[name="title"]');
    if (await titleInput.isVisible({ timeout: 2000 }).catch(() => false)) {
      await titleInput.fill(`申請 ${ts()}`);
    }
    const contentTa = page.locator('textarea[name="content"]');
    if (await contentTa.isVisible({ timeout: 2000 }).catch(() => false)) {
      await contentTa.fill(`シナリオテスト申請 ${new Date().toISOString()}`);
    }
    await page.click('button[type="submit"]');
    await page.waitForLoadState('domcontentloaded');
  }
}

export async function workflowApprove(page: Page): Promise<void> {
  await page.goto('/workflow/approvals');
  await page.waitForLoadState('domcontentloaded');
  const links = page.locator('a[href*="/workflow/applications/"]');
  const count = await links.count();
  if (count === 0) return;
  await links.first().click();
  await page.waitForLoadState('domcontentloaded');
  const approveBtn = page.locator('button:has-text("承認"), form[action*="approve"] button').first();
  if (await approveBtn.isVisible({ timeout: 2000 }).catch(() => false)) {
    await approveBtn.click();
    await page.waitForLoadState('domcontentloaded');
  }
}
