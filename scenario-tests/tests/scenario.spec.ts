/**
 * nr-awesome-groupware シナリオテスト
 *
 * USERS の全員が、それぞれのアカウントでログインして各機能をランダムに操作する。
 * 同時に操作する人数は SCENARIO_WORKERS で変えられる（既定は10）。
 * run-loop.js から INTERVAL_MINUTES ごとに呼び出される。
 */
import { test } from '@playwright/test';
import { rand, randInt, sleep, USERS } from './users';
import { login, loginWithTypo, requestPasswordReset } from './helpers';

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
import { adminBrowse } from './scenarios/admin';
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

// 管理者だけが行うアクション
const ADMIN_ACTIONS: Action[] = [
  { fn: adminBrowse, weight: 15 },
];

// 重みに応じてアクションを展開したルーレット配列
function buildRoulette(actions: Action[]): Action['fn'][] {
  return actions.flatMap(({ fn, weight }) => Array(weight).fill(fn));
}

// ログインのときのミスの割合
const TYPO_RATE = 0.05;
const PASSWORD_RESET_RATE = 0.02;

// 1セッションで実行するアクション数
const ACTIONS_PER_SESSION = 15;

test.describe.configure({ mode: 'parallel' });

for (const user of USERS) {
  test(`ユーザー操作シナリオ [${user.name}]`, async ({ page }) => {
    const roulette = buildRoulette(user.isAdmin ? [...ACTIONS, ...ADMIN_ACTIONS] : ACTIONS);

    // ログイン（ときどき打ち間違いやパスワード忘れが起きる）
    const dice = Math.random();
    if (dice < TYPO_RATE) {
      await loginWithTypo(page, user);
    } else if (dice < TYPO_RATE + PASSWORD_RESET_RATE) {
      await requestPasswordReset(page, user);
    } else {
      await login(page, user);
    }

    // ランダムな待機でスタートタイミングをばらす（0〜5秒）
    await sleep(randInt(0, 5) * 1000);

    // ランダムなアクションを順番に実行
    for (let i = 0; i < ACTIONS_PER_SESSION; i++) {
      const action = rand(roulette);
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
