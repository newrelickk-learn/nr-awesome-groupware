/**
 * nr-awesome-groupware シナリオテスト
 *
 * 10ユーザーが各機能をランダムに操作する。
 * workers=10 で並列実行し、各workerが自分のユーザーアカウントでログインして動く。
 * run-loop.js から1時間ごとに呼び出される。
 */
import { test } from '@playwright/test';
import { pickUser, rand, randInt, sleep } from './users';
import { login } from './helpers';

import { bulletinBrowse, bulletinPost, bulletinComment } from './scenarios/bulletin';
import { calendarBrowse, calendarCreateEvent } from './scenarios/calendar';
import { messageInbox, messageSend } from './scenarios/messaging';
import { chatBrowse, chatSendMessage, chatCreateGroup } from './scenarios/chat';
import { taskBrowse, taskCreate } from './scenarios/tasks';
import { dailyReportBrowse, dailyReportCreate, dailyReportComment } from './scenarios/daily-report';
import { facilityBrowse, facilityReserve } from './scenarios/facility';
import { contactsBrowse, contactCreate } from './scenarios/contacts';
import { workflowBrowse, workflowApply, workflowApprove } from './scenarios/workflow';
import { searchBrowse } from './scenarios/search';
import {
  accessNonExistentResource,
  workflowTemplateNotFound,
  abandonForm,
  browseEmptyList,
  searchNoResults,
  slowBrowse,
  bulletinBadCategory,
} from './scenarios/clumsy';

// 各アクションに相対的な重みを持たせる（閲覧>作成>承認）
type Action = { fn: (page: import('@playwright/test').Page) => Promise<void>; weight: number };

const ACTIONS: Action[] = [
  { fn: bulletinBrowse,       weight: 8 },
  { fn: bulletinPost,         weight: 3 },
  { fn: bulletinComment,      weight: 4 },
  { fn: calendarBrowse,       weight: 6 },
  { fn: calendarCreateEvent,  weight: 2 },
  { fn: messageInbox,         weight: 6 },
  { fn: messageSend,          weight: 3 },
  { fn: chatBrowse,           weight: 6 },
  { fn: chatSendMessage,      weight: 4 },
  { fn: chatCreateGroup,      weight: 1 },
  { fn: taskBrowse,           weight: 6 },
  { fn: taskCreate,           weight: 2 },
  { fn: dailyReportBrowse,    weight: 6 },
  { fn: dailyReportCreate,    weight: 3 },
  { fn: dailyReportComment,   weight: 3 },
  { fn: facilityBrowse,       weight: 5 },
  { fn: facilityReserve,      weight: 2 },
  { fn: contactsBrowse,       weight: 4 },
  { fn: contactCreate,        weight: 1 },
  { fn: workflowBrowse,       weight: 4 },
  { fn: workflowApply,        weight: 2 },
  { fn: workflowApprove,           weight: 2 },
  { fn: searchBrowse,              weight: 5 },
  // てへぺろオペレーション（普通のユーザーがやりがちなミス・空振り）
  { fn: accessNonExistentResource, weight: 3 },
  { fn: workflowTemplateNotFound,  weight: 2 },
  { fn: abandonForm,               weight: 2 },
  { fn: browseEmptyList,           weight: 2 },
  { fn: searchNoResults,           weight: 2 },
  { fn: slowBrowse,                weight: 2 },
  { fn: bulletinBadCategory,       weight: 1 },
];

// 重みに応じてアクションを展開したルーレット配列
const ROULETTE: Array<(page: import('@playwright/test').Page) => Promise<void>> = [];
for (const action of ACTIONS) {
  for (let i = 0; i < action.weight; i++) {
    ROULETTE.push(action.fn);
  }
}

// 1セッションで実行するアクション数（workerIndexでばらつかせる）
const ACTIONS_PER_SESSION = 15;

test.describe.configure({ mode: 'parallel' });

// workers=10 に対応して10テストを定義
for (let workerIdx = 0; workerIdx < 10; workerIdx++) {
  test(`ユーザー操作シナリオ [worker ${workerIdx}]`, async ({ page }, testInfo) => {
    const user = pickUser(testInfo.workerIndex);

    // ログイン
    await login(page, user);

    // ランダムな待機でスタートタイミングをばらす（0〜5秒）
    await sleep(randInt(0, 5) * 1000);

    // ランダムなアクションを順番に実行
    for (let i = 0; i < ACTIONS_PER_SESSION; i++) {
      const action = rand(ROULETTE);
      try {
        await action(page);
      } catch {
        // 個別アクションの失敗はスキップして続行
      }
      // アクション間に人間らしい間隔（2〜10秒）
      await sleep(randInt(2, 10) * 1000);
    }

    // ダッシュボードに戻る
    await page.goto('/dashboard').catch(() => {});
  });
}
