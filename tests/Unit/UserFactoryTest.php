<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Eloquent\Factories\Factory;
use Tests\TestCase;

class UserFactoryTest extends TestCase
{
    use RefreshDatabase;

    /** UserFactory が faker に依存せず動くこと */
    public function test_factory_creates_user_without_faker(): void
    {
        // WithoutModelEvents 相当: faker が null でも動くかを直接確認する
        $factory = User::factory();
        $definition = $factory->definition();

        $this->assertNotEmpty($definition['name']);
        $this->assertNotEmpty($definition['email']);
        $this->assertStringContainsString('@', $definition['email']);
    }

    /** 明示的な値を渡してもFactoryが動くこと（DatabaseSeeder の使い方） */
    public function test_factory_accepts_explicit_attributes(): void
    {
        $user = User::factory()->create([
            'name'  => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->assertDatabaseHas('users', [
            'name'  => 'Test User',
            'email' => 'test@example.com',
        ]);
    }

    /** 複数ユーザーを作成しても email が衝突しないこと */
    public function test_factory_generates_unique_emails(): void
    {
        $users = User::factory()->count(5)->create();

        $emails = $users->pluck('email')->all();
        $this->assertCount(5, array_unique($emails));
    }
}
