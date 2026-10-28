#!/usr/bin/env node
/**
 * シナリオテストを1時間ごとに繰り返す。
 * INTERVAL_MINUTES 環境変数で間隔を変更可能（デフォルト60分）。
 */
const { execSync } = require('child_process');
const INTERVAL_MIN = parseInt(process.env.INTERVAL_MINUTES || '60', 10);
// 0 の場合は終了後すぐに次を実行（setIntervalは使わずループ）
const INTERVAL_MS = INTERVAL_MIN * 60 * 1000;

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

// 初回実行はアプリの起動完了を待つため遅延させる（デフォルト60秒）
const INITIAL_DELAY_SEC = parseInt(process.env.INITIAL_DELAY_SECONDS || '60', 10);
console.log(`[${new Date().toISOString()}] Waiting ${INITIAL_DELAY_SEC}s for app to be ready...`);
async function loop() {
  run();
  if (INTERVAL_MIN <= 0) {
    // 間隔なし: 終了後すぐ次を実行
    setImmediate(loop);
  } else {
    setTimeout(loop, INTERVAL_MS);
  }
}

setTimeout(loop, INITIAL_DELAY_SEC * 1000);
