<?php

namespace Tests\Feature\Controller\Admin;

use App\Models\User\User;
use App\Support\Constants\ViewNames\Admin\ViewNamesAdmin;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = User::factory()->create([
            User::IS_ADMIN => true,
        ]);

        $this->actingAs($admin);
    }

    /** @test */
    public function it_displays_dashboard_view_with_presenter_data(): void
    {
        $response = $this->get(route(RouteNamesAdmin::DASHBOARD));

        $response->assertOk();
        $response->assertViewIs(ViewNamesAdmin::DASHBOARD);
        $response->assertSee(__('Admin Dashboard'));
    }
}
