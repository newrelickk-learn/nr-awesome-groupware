import { Page } from '@playwright/test';
import { UserAccount } from './users';

export async function login(page: Page, user: UserAccount): Promise<void> {
  await page.goto('/login');
  await page.fill('input[name="email"]', user.email);
  await page.fill('input[name="password"]', user.password);
  await page.click('button[type="submit"]');
  await page.waitForURL('**/dashboard');
}

export async function logout(page: Page): Promise<void> {
  await page.goto('/dashboard');
  // Laravelのログアウトはformのsubmit
  const logoutForm = page.locator('form[action*="logout"]').first();
  if (await logoutForm.isVisible()) {
    await logoutForm.locator('button[type="submit"]').click();
  } else {
    await page.goto('/logout');
  }
}

/** ページが存在するか確認（404/500で中断しない） */
export async function safeGoto(page: Page, url: string): Promise<boolean> {
  try {
    const resp = await page.goto(url, { waitUntil: 'domcontentloaded' });
    return (resp?.status() ?? 0) < 400;
  } catch {
    return false;
  }
}

/** フォームが存在すれば送信して成功とみなす */
export async function submitIfExists(
  page: Page,
  selector: string,
): Promise<void> {
  const el = page.locator(selector).first();
  if (await el.isVisible({ timeout: 3000 }).catch(() => false)) {
    await el.click();
    await page.waitForLoadState('domcontentloaded');
  }
}

export function ts(): string {
  return new Date().toISOString().slice(11, 19);
}
