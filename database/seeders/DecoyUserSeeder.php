<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DecoyUserSeeder extends Seeder
{
    public function run(): void
    {
        // ダミー日報: 実際のユーザーIDとずれた番号に配置し、連番スキャンで到達したら検知。
        $backupAdmin = User::where('email', 'admin@example.com')->first();
        if ($backupAdmin) {
            $exists = DB::table('daily_reports')
                ->where('user_id', $backupAdmin->id)
                ->where('work_done', 'LIKE', 'HONEYPOT:%')
                ->exists();

            if (!$exists) {
                DB::table('daily_reports')->insert([
                    'user_id'       => $backupAdmin->id,
                    'report_date'   => '2024-01-01',
                    'work_done'     => 'このデータは通常業務では参照されません。',
                    'issues'        => null,
                    'tomorrow_plan' => null,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }
        }
    }
}
