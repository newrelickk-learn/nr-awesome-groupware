import { Page } from '@playwright/test';
import { ts } from '../helpers';

function futureDateTime(offsetHours: number): string {
  const d = new Date();
  d.setHours(d.getHours() + offsetHours, 0, 0, 0);
  return d.toISOString().slice(0, 16);
}

export async function facilityBrowse(page: Page): Promise<void> {
  console.log(`[INFO][facility] facilityBrowse: start`);
  await page.goto('/facilities');
  await page.waitForLoadState('domcontentloaded');
  const links = page.locator('a[href*="/facilities/"]');
  const count = await links.count();
  console.log(`[INFO][facility] facilityBrowse: found ${count} facilities`);
  if (count > 0) {
    await links.first().click();
    await page.waitForLoadState('domcontentloaded');
    console.log(`[INFO][facility] facilityBrowse: opened facility`);
  }
}

export async function facilityReserve(page: Page): Promise<void> {
  console.log(`[INFO][facility] facilityReserve: start`);
  await page.goto('/facilities');
  await page.waitForLoadState('domcontentloaded');
  const links = page.locator('a[href*="/facilities/"]');
  const count = await links.count();
  if (count === 0) {
    console.log(`[INFO][facility] facilityReserve: no facilities, skip`);
    return;
  }
  await links.first().click();
  await page.waitForLoadState('domcontentloaded');
  const reserveLink = page.locator('a[href*="reservations/create"]').first();
  if (await reserveLink.isVisible({ timeout: 2000 }).catch(() => false)) {
    await reserveLink.click();
    await page.waitForLoadState('domcontentloaded');
    const startInput = page.locator('input[name="start_at"]');
    if (await startInput.isVisible({ timeout: 2000 }).catch(() => false)) {
      await startInput.fill(futureDateTime(2));
    }
    const endInput = page.locator('input[name="end_at"]');
    if (await endInput.isVisible({ timeout: 2000 }).catch(() => false)) {
      await endInput.fill(futureDateTime(3));
    }
    const purposeInput = page.locator('input[name="purpose"], textarea[name="purpose"]').first();
    if (await purposeInput.isVisible({ timeout: 2000 }).catch(() => false)) {
      await purposeInput.fill(`会議 ${ts()}`);
    }
    await page.click('button[type="submit"]');
    await page.waitForLoadState('domcontentloaded');
    console.log(`[INFO][facility] facilityReserve: submitted`);
  } else {
    console.log(`[INFO][facility] facilityReserve: reserve link not found`);
  }
}
