<?php

namespace Controller;

use App\Models\User\User;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use App\Support\Constants\ViewNames\Admin\ViewNamesAdmin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_displays_the_login_form(): void
    {
        $response = $this->get(route(RouteNamesAdmin::LOGIN));
        $response->assertOk()->assertViewIs(ViewNamesAdmin::LOGIN);
    }

    /** @test */
    public function it_logs_in_admin_user_with_correct_credentials(): void
    {
        $password = 'secret123';

        $user = User::factory()->create([
            User::IS_ADMIN => true,
            User::PASSWORD => bcrypt($password),
        ]);

        $response = $this->post(route(RouteNamesAdmin::LOGIN), [
            USER::EMAIL => $user->email,
            USER::PASSWORD => $password,
        ]);

        $response->assertRedirect(route(RouteNamesAdmin::DASHBOARD));
        $this->assertAuthenticatedAs($user);
    }

    /** @test */
    public function it_fails_to_login_with_invalid_credentials(): void
    {
        $response = $this->from(route(RouteNamesAdmin::LOGIN))->post(route(RouteNamesAdmin::LOGIN), [
            USER::EMAIL => 'wrong@example.com',
            USER::PASSWORD => 'invalid',
        ]);

        $response->assertRedirect(route(RouteNamesAdmin::LOGIN));
        $response->assertSessionHasErrors(USER::EMAIL);
        $this->assertGuest();
    }

    /** @test */
    public function it_logs_out_the_user(): void
    {
        $user = User::factory()->create([User::IS_ADMIN => true]);
        $this->actingAs($user);

        $response = $this->post(route(RouteNamesAdmin::LOGOUT));

        $response->assertRedirect(route(RouteNamesAdmin::LOGIN));
        $this->assertGuest();
    }
}
