import { Page } from '@playwright/test';
import { ts } from '../helpers';

export async function dailyReportBrowse(page: Page): Promise<void> {
  console.log(`[INFO][daily-report] dailyReportBrowse: start`);
  await page.goto('/daily-reports');
  await page.waitForLoadState('domcontentloaded');
  const links = page.locator('a[href*="/daily-reports/"]');
  const count = await links.count();
  console.log(`[INFO][daily-report] dailyReportBrowse: found ${count} reports`);
  if (count > 0) {
    await links.first().click();
    await page.waitForLoadState('domcontentloaded');
    console.log(`[INFO][daily-report] dailyReportBrowse: opened report`);
  }
}

export async function dailyReportCreate(page: Page): Promise<void> {
  console.log(`[INFO][daily-report] dailyReportCreate: start`);
  await page.goto('/daily-reports/create');
  await page.waitForLoadState('domcontentloaded');
  const titleInput = page.locator('input[name="title"]');
  if (await titleInput.isVisible({ timeout: 2000 }).catch(() => false)) {
    await titleInput.fill(`日報 ${ts()}`);
  }
  const bodyTa = page.locator('textarea[name="body"]');
  if (await bodyTa.isVisible({ timeout: 2000 }).catch(() => false)) {
    await bodyTa.fill(`本日の作業内容。シナリオテスト ${new Date().toISOString()}`);
  }
  await page.click('button[type="submit"]');
  await page.waitForLoadState('domcontentloaded');
  console.log(`[INFO][daily-report] dailyReportCreate: submitted`);
}

export async function dailyReportComment(page: Page): Promise<void> {
  console.log(`[INFO][daily-report] dailyReportComment: start`);
  await page.goto('/daily-reports');
  await page.waitForLoadState('domcontentloaded');
  const links = page.locator('a[href*="/daily-reports/"]');
  const count = await links.count();
  if (count === 0) {
    console.log(`[INFO][daily-report] dailyReportComment: no reports, skip`);
    return;
  }
  await links.first().click();
  await page.waitForLoadState('domcontentloaded');
  const textarea = page.locator('textarea[name="body"]').first();
  if (await textarea.isVisible({ timeout: 2000 }).catch(() => false)) {
    await textarea.fill(`コメント ${ts()}`);
    await page.click('button[type="submit"]');
    await page.waitForLoadState('domcontentloaded');
    console.log(`[INFO][daily-report] dailyReportComment: submitted`);
  } else {
    console.log(`[INFO][daily-report] dailyReportComment: comment form not found`);
  }
}
