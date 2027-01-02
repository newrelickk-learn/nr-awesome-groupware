import { Page } from '@playwright/test';
import { randInt, sleep, UserAccount } from './users';

export async function login(page: Page, user: UserAccount): Promise<void> {
  await page.goto('/login');
  await page.fill('input[name="email"]', user.email);
  await page.fill('input[name="password"]', user.password);
  await page.click('button[type="submit"]');
  await page.waitForURL('**/dashboard');
}

/** パスワードを1回打ち間違えてから、正しく入り直す */
export async function loginWithTypo(page: Page, user: UserAccount): Promise<void> {
  console.log('[INFO][login] loginWithTypo: start');
  await page.goto('/login');
  await page.fill('input[name="email"]', user.email);
  await page.fill('input[name="password"]', user.password.slice(0, -1));
  await page.click('button[type="submit"]');
  await page.waitForLoadState('domcontentloaded');
  await sleep(randInt(2000, 5000));
  await login(page, user);
}

/** パスワードを忘れたと思って再設定メールを頼み、思い出してログインする */
export async function requestPasswordReset(page: Page, user: UserAccount): Promise<void> {
  console.log('[INFO][login] requestPasswordReset: start');
  await page.goto('/login');
  await page.click('a[href*="forgot-password"]');
  await page.fill('input[name="email"]', user.email);
  await sleep(randInt(1000, 3000));
  await page.click('button[type="submit"]');
  await page.waitForLoadState('domcontentloaded');
  await sleep(randInt(2000, 5000));
  await login(page, user);
}

export async function logout(page: Page): Promise<void> {
  await page.goto('/dashboard');
  const logoutForm = page.locator('form[action*="logout"]').first();
  if (await logoutForm.isVisible()) {
    await logoutForm.locator('button[type="submit"]').click();
  } else {
    await page.goto('/logout');
  }
}

export async function safeGoto(page: Page, url: string): Promise<boolean> {
  try {
    const resp = await page.goto(url, { waitUntil: 'domcontentloaded' });
    return (resp?.status() ?? 0) < 400;
  } catch {
    return false;
  }
}

export async function submitIfExists(page: Page, selector: string): Promise<void> {
  const el = page.locator(selector).first();
  if (await el.isVisible({ timeout: 3000 }).catch(() => false)) {
    await el.click();
    await page.waitForLoadState('domcontentloaded');
  }
}

export function ts(): string {
  return new Date().toISOString().slice(11, 19);
}
