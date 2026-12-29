<?php

namespace Tests\Unit\Services;

use App\Models\User\User;
use App\Repositories\User\UserRepository;
use App\Services\Auth\IAuthService;
use App\Services\Auth\AuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Mockery;
use Tests\TestCase;

/**
 * @covers \App\Services\Auth\AuthService
 * @group auth
 */
class AuthServiceTest extends TestCase
{
    use RefreshDatabase;

    private IAuthService $authService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->userRepository = Mockery::mock(UserRepository::class);
        $this->authService = new AuthService($this->userRepository);    }

    /** @test */
    public function it_logs_in_successfully_with_correct_credentials(): void
    {
        $email = "admin@example.com";
        $password = "secret123";

        $user = User::factory()->create([
            User::IS_ADMIN => true,
            User::EMAIL => $email,
            User::PASSWORD => bcrypt($password),
        ]);

        $this->assertGuest();

        $this->authService->login([
            User::EMAIL => $email,
            User::PASSWORD => $password,
        ], false);

        $this->assertAuthenticatedAs($user);
    }

    /** @test */
    public function it_throws_exception_with_invalid_credentials(): void
    {
        $this->expectException(ValidationException::class);

        $this->authService->login([
            User::EMAIL => 'wrong@example.com',
            User::PASSWORD => 'invalid',
        ], false);
    }

    /** @test */
    public function it_logs_out_authenticated_user(): void
    {
        $user = User::factory()->create([
            User::IS_ADMIN => true,
        ]);

        $this->be($user);
        $this->assertAuthenticated();

        $this->authService->logout();

        $this->assertGuest();
    }
}
