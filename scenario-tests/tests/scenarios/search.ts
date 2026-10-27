import { Page } from '@playwright/test';
import { rand } from '../users';

const KEYWORDS = ['テスト', '会議', '報告', 'タスク', '申請', '日報'];

export async function searchBrowse(page: Page): Promise<void> {
  const keyword = rand(KEYWORDS);
  await page.goto(`/search/results?q=${encodeURIComponent(keyword)}`);
  await page.waitForLoadState('domcontentloaded');
}
