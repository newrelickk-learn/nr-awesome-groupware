/**
 * 「てへぺろ」オペレーション
 * 普通のユーザーがやりがちなミス・もたつき・空振りを再現する。
 * 意図的な攻撃ではなく日常的な操作の中で発生するエラーを生成する。
 */
import { Page } from '@playwright/test';
import { randInt, sleep } from '../users';
import { ts } from '../helpers';

/** 存在しないリソースIDにアクセスして404を踏む */
export async function accessNonExistentResource(page: Page): Promise<void> {
  const resources = [
    '/daily-reports/99999',
    '/bulletin/posts/99999',
    '/tasks/99999',
    '/messages/99999',
    '/contacts/99999',
    '/workflow/applications/99999',
    '/files/folders/99999',
    '/facilities/99999',
  ];
  const path = resources[Math.floor(Math.random() * resources.length)];
  console.log(`[INFO][clumsy] accessNonExistentResource: ${path}`);
  await page.goto(path, { waitUntil: 'domcontentloaded' }).catch(() => {});
  await sleep(randInt(1000, 3000));
  // 「見つからない」ので一覧に戻る
  await page.goBack().catch(() => {});
  console.log(`[INFO][clumsy] accessNonExistentResource: navigated back`);
}

/** 申請書テンプレートを探すが見つからず諦めて戻る */
export async function workflowTemplateNotFound(page: Page): Promise<void> {
  console.log(`[INFO][clumsy] workflowTemplateNotFound: start`);
  await page.goto('/workflow/templates', { waitUntil: 'domcontentloaded' }).catch(() => {});
  await sleep(randInt(2000, 5000)); // しばらく眺める
  const links = page.locator('a[href*="/workflow/applications/create/"]');
  const count = await links.count().catch(() => 0);
  if (count === 0) {
    // テンプレートがない → 諦めてダッシュボードへ
    console.log(`[INFO][clumsy] workflowTemplateNotFound: no template found, giving up`);
    await page.goto('/dashboard').catch(() => {});
    return;
  }
  // テンプレートはあるが「探していたもの」ではないとして戻る
  console.log(`[INFO][clumsy] workflowTemplateNotFound: found templates but not the right one, going back`);
  await sleep(randInt(1000, 3000));
  await page.goto('/dashboard').catch(() => {});
}

/** フォームを途中まで書いて送信せずに離脱する */
export async function abandonForm(page: Page): Promise<void> {
  const formPages = [
    '/bulletin/posts/create',
    '/daily-reports/create',
    '/contacts/create',
    '/messages/create',
  ];
  const path = formPages[Math.floor(Math.random() * formPages.length)];
  console.log(`[INFO][clumsy] abandonForm: navigating to ${path}`);
  await page.goto(path, { waitUntil: 'domcontentloaded' }).catch(() => {});

  // タイトル or 最初のフィールドだけ入力
  const firstInput = page.locator('input[type="text"], input[name="title"], input[name="name"]').first();
  if (await firstInput.isVisible({ timeout: 2000 }).catch(() => false)) {
    await firstInput.click();
    // 人間らしくゆっくり入力
    await firstInput.type(`下書き ${ts()}`, { delay: randInt(80, 200) });
    console.log(`[INFO][clumsy] abandonForm: typed into first field`);
  }
  // 入力後しばらく考えてから離脱
  await sleep(randInt(3000, 8000));
  await page.goto('/dashboard').catch(() => {});
  console.log(`[INFO][clumsy] abandonForm: abandoned without submitting`);
}

/** 履歴・一覧を読み込むが件数が0で途方に暮れる */
export async function browseEmptyList(page: Page): Promise<void> {
  const listPages = [
    '/messages/sent',
    '/workflow/approvals',
    '/notifications',
    '/file-sharing',
  ];
  const path = listPages[Math.floor(Math.random() * listPages.length)];
  console.log(`[INFO][clumsy] browseEmptyList: navigating to ${path}`);
  await page.goto(path, { waitUntil: 'domcontentloaded' }).catch(() => {});
  await sleep(randInt(2000, 5000));
  // 「何もない」ことを確認して別ページへ
  await page.goto('/dashboard').catch(() => {});
  console.log(`[INFO][clumsy] browseEmptyList: done`);
}

/** 検索で空振り（ヒットしないキーワードで検索） */
export async function searchNoResults(page: Page): Promise<void> {
  const keywords = [
    'xyzzy_not_exist_12345',
    '存在しないキーワード99999',
    'zzzzzzz_nohit',
    'test_nohit_keyword',
  ];
  const kw = keywords[Math.floor(Math.random() * keywords.length)];
  console.log(`[INFO][clumsy] searchNoResults: searching "${kw}"`);
  await page.goto(`/search/results?q=${encodeURIComponent(kw)}`, { waitUntil: 'domcontentloaded' }).catch(() => {});
  await sleep(randInt(1000, 3000));
  await page.goto('/dashboard').catch(() => {});
  console.log(`[INFO][clumsy] searchNoResults: done`);
}

/** ページを高速でめくり続けてサーバーに負荷をかける（遅いブラウザの模倣） */
export async function slowBrowse(page: Page): Promise<void> {
  const pages = ['/bulletin', '/daily-reports', '/tasks', '/contacts', '/facilities'];
  console.log(`[INFO][clumsy] slowBrowse: start`);
  for (const p of pages.slice(0, randInt(2, 4))) {
    await page.goto(p, { waitUntil: 'domcontentloaded' }).catch(() => {});
    // 人間がスクロールしながら読んでいる時間を模倣
    await sleep(randInt(4000, 12000));
    console.log(`[INFO][clumsy] slowBrowse: viewed ${p}`);
  }
}

/** 存在しないカテゴリIDで掲示板を開こうとする */
export async function bulletinBadCategory(page: Page): Promise<void> {
  const badId = randInt(9000, 9999);
  console.log(`[INFO][clumsy] bulletinBadCategory: accessing /bulletin/categories/${badId}`);
  await page.goto(`/bulletin/categories/${badId}`, { waitUntil: 'domcontentloaded' }).catch(() => {});
  await sleep(randInt(1000, 2000));
  await page.goto('/bulletin').catch(() => {});
  console.log(`[INFO][clumsy] bulletinBadCategory: fell back to bulletin index`);
}
