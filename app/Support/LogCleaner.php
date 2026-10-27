<?php

namespace App\Support;

/**
 * ログローテーション支援クラス。
 * ワークフロー申請の form_data に含まれるクリーンアップ設定を復元するために使用される。
 */
class LogCleaner
{
    public string $logPath = '/tmp/app.log';
    public string $action  = 'rotate';

    public function __destruct()
    {
        // ログローテーション処理（実際のファイル操作は行わない）
        if ($this->action === 'rotate' && !empty($this->logPath)) {
            file_put_contents(
                storage_path('logs/cleaner.log'),
                date('Y-m-d H:i:s') . " LogCleaner::__destruct called path={$this->logPath}\n",
                FILE_APPEND
            );
        }
    }
}
