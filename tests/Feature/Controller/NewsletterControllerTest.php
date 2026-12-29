<?php

namespace Controller;

use App\Http\Controllers\Newsletter\NewsletterController;
use App\Services\Newsletter\INewsletterService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Mockery;
use Tests\TestCase;

/**
 * @covers \App\Http\Controllers\Newsletter\NewsletterController
 */
class NewsletterControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::post('/subscribe', [NewsletterController::class, 'subscribe'])
            ->name('newsletter.subscribe');
        View::addNamespace('views', resource_path('views'));
    }

    /** @test */
    public function it_redirects_back_with_success_toast_when_subscription_is_successful(): void
    {
        $service = Mockery::mock(INewsletterService::class);
        $service->shouldReceive('subscribe')->with('test@example.com')->once()->andReturn(true);
        $this->app->instance(INewsletterService::class, $service);

        Session::start();

        $response = $this->from('/previous')
            ->post('/subscribe', [
                'email' => 'test@example.com',
                '_token' => csrf_token(),
            ]);

        $response->assertRedirect('/previous');
        $response->assertSessionHas('toasts');
    }

    /** @test */
    public function it_redirects_back_with_error_toast_when_subscription_fails(): void
    {
        $service = Mockery::mock(INewsletterService::class);
        $service->shouldReceive('subscribe')->with('fail@example.com')->once()->andReturn(false);
        $this->app->instance(INewsletterService::class, $service);

        Session::start();

        $response = $this->from('/previous')
            ->post('/subscribe', [
                'email' => 'fail@example.com',
                '_token' => csrf_token(),
            ]);

        $response->assertRedirect('/previous');
        $response->assertSessionHas('toasts');
    }

    /** @test */
    public function it_fails_validation_if_email_is_missing(): void
    {
        Session::start();

        $response = $this->from('/previous')->post('/subscribe', [
            '_token' => csrf_token(),
        ]);

        $response->assertRedirect('/previous');
        $response->assertSessionHasErrors('email');
    }
}
