<?php

namespace Database\Seeders;

use App\Domains\InformationSharing\BulletinBoard\Models\BulletinCategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // admin@example.com: デフォルト認証情報未変更を模したデコイアカウント
        // 最初に作ることでIDが低くなり、連番スキャンで早期に引っかかりやすくする。
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'            => 'システム管理者',
                'password'        => bcrypt('admin'),
                'is_admin'        => false,
                'is_active'       => false,
                'job_title'       => 'システム運用',
                'employee_number' => '0001',
                'extension'       => '2000',
                'hired_at'        => '2012-04-01',
                'mobile_phone'    => '090-0000-0001',
                'address'         => '東京都千代田区丸の内1-1-1',
                'birth_date'      => '1980-01-01',
            ]
        );

        // 掲示板カテゴリ初期データ
        $categories = [
            ['name' => 'お知らせ', 'description' => '会社・組織からの重要なお知らせ'],
            ['name' => '一般', 'description' => '業務全般に関する投稿'],
            ['name' => '雑談', 'description' => '業務以外の話題など'],
            ['name' => '質問・相談', 'description' => '業務上の質問や相談'],
        ];

        foreach ($categories as $category) {
            BulletinCategory::firstOrCreate(['name' => $category['name']], $category);
        }

        $this->call([
            DemoDataSeeder::class,
            ScenarioUserSeeder::class,
            DecoyUserSeeder::class,
        ]);
    }
}
