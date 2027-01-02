import { Page } from '@playwright/test';
import { randInt, sleep } from '../users';

/** 管理者が管理画面を見て回る（設定は変更しない） */
export async function adminBrowse(page: Page): Promise<void> {
  console.log('[INFO][admin] adminBrowse: start');
  await page.goto('/admin', { waitUntil: 'domcontentloaded' });
  await sleep(randInt(1000, 3000));

  const pages = ['/admin/users', '/admin/organizations', '/admin/settings'];
  const path = pages[randInt(0, pages.length - 1)];
  await page.goto(path, { waitUntil: 'domcontentloaded' });
  await sleep(randInt(1000, 3000));
  console.log(`[INFO][admin] adminBrowse: viewed ${path}`);
}
