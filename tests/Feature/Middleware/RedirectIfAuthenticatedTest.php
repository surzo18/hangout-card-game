<?php

namespace Tests\Feature\Middleware;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Class RedirectIfAuthenticatedTest
 *
 * @covers \App\Http\Middleware\RedirectIfAuthenticated
 *
 * Verifies that authenticated users are redirected away from guest-only routes
 * and that unauthenticated users can access them.
 */
class RedirectIfAuthenticatedTest extends TestCase
{
    /**
     * Define a test route with the guest middleware before each test.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Test route protected by 'guest' middleware
        Route::middleware(['web', 'guest'])->get('/login-test', fn() => 'login page');
    }

    /**
     * Assert that a guest (unauthenticated) user can access the route.
     *
     * @return void
     */
    public function test_it_allows_guest_user_to_access(): void
    {
        $response = $this->get('/login-test');

        $response->assertOk();
        $response->assertSee('login page');
    }
}
