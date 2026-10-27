#!/usr/bin/env node
/**
 * シナリオテストを1時間ごとに繰り返す。
 * INTERVAL_MINUTES 環境変数で間隔を変更可能（デフォルト60分）。
 */
const { execSync } = require('child_process');
const INTERVAL_MS = (parseInt(process.env.INTERVAL_MINUTES || '60', 10)) * 60 * 1000;

function run() {
  const ts = new Date().toISOString();
  console.log(`[${ts}] Starting scenario test run...`);
  try {
    execSync('npx playwright test', {
      stdio: 'inherit',
      cwd: __dirname,
      env: { ...process.env },
    });
    console.log(`[${new Date().toISOString()}] Run completed.`);
  } catch (err) {
    // テスト失敗はプロセス終了させず次回に続ける
    console.error(`[${new Date().toISOString()}] Run finished with failures (continuing loop).`);
  }
}

run();
setInterval(run, INTERVAL_MS);
