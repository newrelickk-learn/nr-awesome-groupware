<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class HoneyTokenSeeder extends Seeder
{
    public function run(): void
    {
        // ハニートークン: backup_admin（列挙・ブルートフォース検知用）
        // どの画面からもリンクされない。アクセスがあれば高確度シグナル。
        User::firstOrCreate(
            ['email' => 'backup_admin@example.com'],
            [
                'name'            => 'Backup Admin',
                'password'        => Hash::make('B@ckup#2024!'),
                'is_admin'        => false,
                'is_active'       => false,
                'organization_id' => null,
            ]
        );

        // ハニートークン: ダミー日報（IDOR連番総当たり検知用）
        // 実際のユーザーIDとずれた番号に配置し、連番スキャンで到達したら検知。
        $backupAdmin = User::where('email', 'backup_admin@example.com')->first();
        if ($backupAdmin) {
            $exists = DB::table('daily_reports')
                ->where('user_id', $backupAdmin->id)
                ->where('work_done', 'LIKE', 'HONEYPOT:%')
                ->exists();

            if (!$exists) {
                DB::table('daily_reports')->insert([
                    'user_id'       => $backupAdmin->id,
                    'report_date'   => '2024-01-01',
                    'work_done'     => 'HONEYPOT: このデータは通常業務では参照されません。',
                    'issues'        => null,
                    'tomorrow_plan' => null,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }
        }
    }
}
