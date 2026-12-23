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

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password'), 'is_active' => false]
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
            HoneyTokenSeeder::class,
        ]);
    }
}
