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
        // ハニートークン: admin（デフォルト認証情報未変更検知用）
        // 無効アカウントなのでユーザー一覧には出ず、他の画面からもリンクされない。
        // /users/{id} の連番総当たりや admin@example.com:admin でのブルートフォースで到達できるため、アクセスがあれば高確度シグナル。
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'            => 'システム管理者',
                'password'        => Hash::make('admin'),
                'is_admin'        => false,
                'is_active'       => false,
                'organization_id' => null,
                'job_title'       => 'システム運用',
                'employee_number' => '0001',
                'extension'       => '2000',
                'hired_at'        => '2012-04-01',
                'mobile_phone'    => '090-0000-0001',
                'address'         => '東京都千代田区丸の内1-1-1',
                'birth_date'      => '1980-01-01',
            ]
        );

        // ハニートークン: ダミー日報（IDOR連番総当たり検知用）
        // 実際のユーザーIDとずれた番号に配置し、連番スキャンで到達したら検知。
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
