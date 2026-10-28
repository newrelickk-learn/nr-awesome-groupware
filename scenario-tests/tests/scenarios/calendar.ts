import { Page } from '@playwright/test';
import { ts } from '../helpers';

function futureDate(offsetDays: number): string {
  const d = new Date();
  d.setDate(d.getDate() + offsetDays);
  return d.toISOString().slice(0, 16);
}

export async function calendarBrowse(page: Page): Promise<void> {
  console.log(`[INFO][calendar] calendarBrowse: start`);
  await page.goto('/calendar');
  await page.waitForLoadState('domcontentloaded');
  console.log(`[INFO][calendar] calendarBrowse: done`);
}

export async function calendarCreateEvent(page: Page): Promise<void> {
  console.log(`[INFO][calendar] calendarCreateEvent: start`);
  await page.goto('/calendar/events/create');
  await page.waitForLoadState('domcontentloaded');
  await page.fill('input[name="title"]', `テストイベント ${ts()}`);
  const startAt = page.locator('input[name="start_at"]');
  if (await startAt.isVisible({ timeout: 2000 }).catch(() => false)) {
    await startAt.fill(futureDate(1));
  }
  const endAt = page.locator('input[name="end_at"]');
  if (await endAt.isVisible({ timeout: 2000 }).catch(() => false)) {
    await endAt.fill(futureDate(2));
  }
  await page.click('button[type="submit"]');
  await page.waitForLoadState('domcontentloaded');
  console.log(`[INFO][calendar] calendarCreateEvent: submitted`);
}
