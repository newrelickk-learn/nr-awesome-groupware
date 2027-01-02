<?php

namespace Tests\Unit;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoDataSeeder;
use Database\Seeders\ScenarioUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    /** DatabaseSeeder が完走してユーザーとカテゴリが作成されること */
    public function test_database_seeder_runs_without_error(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
        $this->assertDatabaseHas('bulletin_categories', ['name' => 'お知らせ']);
        $this->assertDatabaseHas('bulletin_categories', ['name' => '一般']);
        $this->assertDatabaseHas('bulletin_categories', ['name' => '雑談']);
        $this->assertDatabaseHas('bulletin_categories', ['name' => '質問・相談']);
    }

    /** シナリオ用の追加ユーザーが、既存ユーザーの後ろのIDで、重複なく作成されること */
    public function test_scenario_users_are_added_after_existing_users(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $emails = array_column(ScenarioUserSeeder::USERS, 1);
        $added = User::whereIn('email', $emails);

        $this->assertSame(count($emails), $added->count());
        $this->assertGreaterThan(User::whereNotIn('email', $emails)->max('id'), $added->min('id'));
        $this->assertDatabaseCount('contacts', 10 * 5000);
    }

    /** DemoDataSeeder が完走して10名のユーザーと管理者が作成されること */
    public function test_demo_data_seeder_creates_all_users(): void
    {
        $this->seed(DemoDataSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'admin@example.com', 'is_admin' => true]);

        foreach (range(1, 9) as $i) {
            $this->assertDatabaseHas('users', ['email' => "user{$i}@example.com"]);
        }

        // 管理者1名 + 一般10名
        $this->assertSame(11, User::count());
    }

    /** DemoDataSeeder を2回実行しても重複しないこと（firstOrCreate の確認） */
    public function test_demo_data_seeder_is_idempotent(): void
    {
        $this->seed(DemoDataSeeder::class);
        $this->seed(DemoDataSeeder::class);

        $this->assertSame(11, User::count());
    }
}
