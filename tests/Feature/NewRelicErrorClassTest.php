<?php

namespace App\Support {
    // New Relic 拡張なしでも、送信される例外クラスを確認できるようにする
    function extension_loaded(string $name): bool
    {
        return $name === 'newrelic' || \extension_loaded($name);
    }

    function newrelic_add_custom_parameter(string $key, mixed $value): void
    {
        \Tests\Feature\NewRelicErrorClassTest::$attributes[$key] = $value;
    }

    function newrelic_notice_error(string $message, ?\Throwable $e = null): void
    {
        \Tests\Feature\NewRelicErrorClassTest::$noticed[] = $e ? $e::class : 'NoticedError';
    }
}

namespace App\Http\Middleware {
    function extension_loaded(string $name): bool
    {
        return $name === 'newrelic' || \extension_loaded($name);
    }

    function newrelic_name_transaction(string $name): void
    {
        \Tests\Feature\NewRelicErrorClassTest::$transactionName = $name;
    }

    function newrelic_add_custom_parameter(string $key, mixed $value): void
    {
        \Tests\Feature\NewRelicErrorClassTest::$attributes[$key] = $value;
    }

    function newrelic_notice_error(string $message): void
    {
        \Tests\Feature\NewRelicErrorClassTest::$noticed[] = 'NoticedError';
    }
}

namespace Tests\Feature {

    use App\Exceptions\AdminRequiredException;
    use App\Exceptions\SuspiciousSearchResultException;
    use App\Models\User;
    use Illuminate\Database\Eloquent\ModelNotFoundException;
    use Illuminate\Database\QueryException;
    use Illuminate\Session\TokenMismatchException;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Route;
    use PHPUnit\Framework\Attributes\DataProvider;
    use Symfony\Component\HttpKernel\Exception\HttpException;
    use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
    use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
    use Tests\TestCase;

    class NewRelicErrorClassTest extends TestCase
    {
        /** @var list<string> */
        public static array $noticed = [];

        /** @var array<string, mixed> */
        public static array $attributes = [];

        public static ?string $transactionName = null;

        protected function setUp(): void
        {
            parent::setUp();
            self::$noticed = [];
            self::$attributes = [];
            self::$transactionName = null;
        }

        public static function errors(): array
        {
            return [
                'SQL error'       => [fn () => DB::select('SELECT * FROM no_such_table'), 500, QueryException::class],
                'missing model'   => [fn () => throw new ModelNotFoundException(), 404, ModelNotFoundException::class],
                'CSRF'            => [fn () => throw new TokenMismatchException(), 419, TokenMismatchException::class],
                'forbidden'       => [fn () => abort(403), 403, HttpException::class],
                'suspicious SQLi' => [fn () => throw new SuspiciousSearchResultException(), 500, SuspiciousSearchResultException::class],
                'no exception'    => [fn () => response('ng', 400), 400, 'NoticedError'],
            ];
        }

        #[DataProvider('errors')]
        public function test_last_noticed_error_has_the_original_class(\Closure $action, int $status, string $class): void
        {
            Route::middleware('web')->get('/_nr_test', $action);

            $this->get('/_nr_test')->assertStatus($status);

            // エージェントは最後の呼び出しだけを保持する
            $this->assertSame($class, end(self::$noticed));
        }

        public function test_admin_required_is_noticed_as_expected(): void
        {
            Route::middleware(['web', 'admin'])->get('/_nr_admin', fn () => 'ok');

            $this->get('/_nr_admin')->assertForbidden();

            $this->assertSame(AdminRequiredException::class, end(self::$noticed));
            $this->assertTrue(self::$attributes['error.expected']);
        }

        public function test_other_errors_are_not_marked_as_expected(): void
        {
            Route::middleware('web')->get('/_nr_test', fn () => abort(403));

            $this->get('/_nr_test')->assertForbidden();

            $this->assertArrayNotHasKey('error.expected', self::$attributes);
        }

        public function test_errors_outside_the_web_group_are_classified(): void
        {
            $this->get('/_nr_no_such_route')->assertNotFound();
            $this->assertSame(NotFoundHttpException::class, end(self::$noticed));

            Route::get('/_nr_get_only', fn () => 'ok');
            $this->post('/_nr_get_only')->assertStatus(405);
            $this->assertSame(MethodNotAllowedHttpException::class, end(self::$noticed));
        }

        public function test_requests_outside_the_web_group_have_name_and_client_ip(): void
        {
            $this->get('/_nr_no_such_route/123')->assertNotFound();

            $this->assertSame('GET /_nr_no_such_route/{id}', self::$transactionName);
            $this->assertSame('127.0.0.1', self::$attributes['client.ip']);
        }

        public function test_redirects_to_login_have_name_and_client_ip(): void
        {
            $this->get('/dashboard')->assertRedirect();

            $this->assertSame('GET /dashboard', self::$transactionName);
            $this->assertSame('127.0.0.1', self::$attributes['client.ip']);
            $this->assertArrayNotHasKey('user.id', self::$attributes);
        }

        public function test_logged_in_user_is_recorded(): void
        {
            Route::middleware('web')->get('/_nr_test', fn () => 'ok');
            $user = (new User())->forceFill(['id' => 3, 'email' => 'user@example.com']);

            $this->actingAs($user)->get('/_nr_test')->assertOk();

            $this->assertSame(3, self::$attributes['user.id']);
            $this->assertSame('user@example.com', self::$attributes['user.email']);
        }

        public function test_redirecting_exceptions_are_not_noticed(): void
        {
            $this->get('/dashboard')->assertRedirect();
            $this->assertSame([], self::$noticed);
        }
    }
}
