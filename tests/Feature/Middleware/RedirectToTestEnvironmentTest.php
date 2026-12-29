<?php

namespace Tests\Feature\Middleware;

use App\Http\Middleware\RestrictToTestEnvironment;
use App\Models\User\User;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use App\Support\Constants\RouteNames\RouteNamesCheckout;
use App\Support\Constants\ViewNames\Admin\ViewNamesAdmin;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class RedirectToTestEnvironmentTest
 *
 * Tests behavior of RestrictToTestEnvironment middleware for different environments and user states.
 *
 * @covers \App\Http\Middleware\RestrictToTestEnvironment
 * @group middleware
 */
class RedirectToTestEnvironmentTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Register required test routes.
     */
    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('web')->group(function () {
            Route::get('/login', fn () => 'login')->name(ViewNamesAdmin::LOGIN);
            Route::get('/login-post', fn () => 'login post')->name(ViewNamesAdmin::LOGIN_POST);
            Route::get('/logout', fn () => 'logout')->name(ViewNamesAdmin::LOGOUT);
            Route::get('/protected', fn () => 'protected')
                ->middleware(RestrictToTestEnvironment::class)
                ->name('protected');
        });

        app('router')->getRoutes()->refreshNameLookups();
    }

    /**
     * Assert that unauthenticated users are redirected to login when in test environment.
     *
     * @return void
     */
    public function test_it_redirects_guest_users_to_login_in_test_environment(): void
    {
        $this->app->detectEnvironment(fn () => 'preprod');

        $response = $this->get('/protected');

        $response->assertRedirect(route(RouteNamesAdmin::LOGIN));
    }

    /**
     * Assert that excluded routes are allowed for guests even in test environment.
     *
     * @return void
     */
    public function test_it_allows_access_to_excluded_routes_in_test_environment(): void
    {
        $this->app->detectEnvironment(fn () => 'test');

        $response = $this->get(route(RouteNamesAdmin::LOGIN));

        $response->assertOk();
        $response->assertSee('login');
    }

    /**
     * Assert that authenticated users can access protected routes in test environment.
     *
     * @return void
     */
    public function test_it_allows_authenticated_users_to_access_protected_routes(): void
    {
        $this->app->detectEnvironment(fn () => 'test');

        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/protected');

        $response->assertOk();
        $response->assertSee('protected');
    }

    /**
     * Assert that middleware allows access in non-test environments for any user.
     *
     * @return void
     */
    public function test_it_allows_guests_in_non_test_environments(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        $response = $this->get('/protected');

        $response->assertOk();
        $response->assertSee('protected');
    }
}
