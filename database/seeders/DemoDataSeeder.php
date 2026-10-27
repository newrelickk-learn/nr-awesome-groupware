<?php

namespace Database\Seeders;

use App\Domains\OrganizationUser\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // 組織作成（既に存在する場合は firstOrCreate）
        $org1 = Organization::firstOrCreate(
            ['name' => '営業部'],
            ['description' => '営業チーム']
        );
        $org2 = Organization::firstOrCreate(
            ['name' => '開発部'],
            ['description' => '開発チーム']
        );
        $org3 = Organization::firstOrCreate(
            ['name' => '総務部'],
            ['description' => '総務チーム']
        );

        // 管理者ユーザー作成（既に存在する場合はスキップ）
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => '管理者 太郎',
                'password' => bcrypt('password'),
                'is_admin' => true,
                'is_active' => true,
                'organization_id' => $org1->id,
            ]
        );

        // 一般ユーザー作成（シナリオテスト用に10名）
        $names = ['田中 花子', '鈴木 次郎', '佐藤 三郎', '高橋 四郎', '伊藤 五郎',
                  '渡辺 六郎', '中村 七子', '小林 八郎', '加藤 九子', '松本 十子'];
        $orgIds = [$org1->id, $org2->id, $org3->id];
        foreach ($names as $i => $name) {
            User::firstOrCreate(
                ['email' => 'user' . ($i + 1) . '@example.com'],
                [
                    'name' => $name,
                    'password' => bcrypt('password'),
                    'is_admin' => false,
                    'is_active' => true,
                    'organization_id' => $orgIds[$i % 3],
                ]
            );
        }

        // 掲示板カテゴリが未作成の場合のみ作成
        if (DB::table('bulletin_categories')->count() === 0) {
            foreach (['お知らせ', '一般', '雑談', '質問・相談'] as $cat) {
                DB::table('bulletin_categories')->insert([
                    'name' => $cat,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // 掲示板投稿サンプル
        $catId = DB::table('bulletin_categories')->where('name', 'お知らせ')->value('id');
        if ($catId && DB::table('bulletin_posts')->where('user_id', $admin->id)->count() === 0) {
            DB::table('bulletin_posts')->insert([
                'category_id' => $catId,
                'user_id' => $admin->id,
                'title' => 'グループウェアへようこそ',
                'body' => 'このシステムは社内コミュニケーションを支援するグループウェアです。各機能をご活用ください。',
                'is_pinned' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
