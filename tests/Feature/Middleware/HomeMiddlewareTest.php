<?php

namespace Middleware;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Class HomeMiddlewareTest
 *
 * This feature test verifies that the 'home' route
 * is properly protected by the 'track.source' middleware.
 *
 * Ensures middleware registration is not lost during route refactoring.
 */
class HomeMiddlewareTest extends TestCase
{
    /**
     * Test that the 'home' route includes the 'track.source' middleware.
     *
     * @return void
     */
    public function test_home_route_has_track_source_middleware(): void
    {
        // Retrieve the route by name
        $route = Route::getRoutes()->getByName('home');

        // Assert that the route exists
        $this->assertNotNull($route, 'Route named "home" was not found.');

        // Get all middleware applied to the route (including group middleware)
        $middleware = $route->gatherMiddleware();

        // Assert that 'track.source' middleware is present
        $this->assertContains('track.source', $middleware);
    }
}
