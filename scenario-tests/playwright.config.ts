import { defineConfig, devices } from '@playwright/test';

const BASE_URL = process.env.BASE_URL || 'http://awesome-groupware';

export default defineConfig({
  testDir: './tests',
  fullyParallel: true,
  retries: 0,
  // 同時に操作する人数。USERS より少ない場合は、空いた枠から順に全員が操作する
  workers: Number(process.env.SCENARIO_WORKERS) || 10,
  timeout: 300000, // 5分: 15アクション×最大10秒+待機を考慮
  reporter: [
    ['list'],
    ['json', { outputFile: '/results/results.json' }],
  ],
  use: {
    baseURL: BASE_URL,
    trace: 'off',
    screenshot: 'off',
    video: 'off',
    actionTimeout: 15000,
    navigationTimeout: 30000,
  },
  projects: [
    {
      name: 'chromium',
      use: {
        ...devices['Desktop Chrome'],
        headless: true,
        launchOptions: {
          args: ['--no-sandbox', '--disable-setuid-sandbox', '--disable-dev-shm-usage'],
        },
      },
    },
  ],
});
