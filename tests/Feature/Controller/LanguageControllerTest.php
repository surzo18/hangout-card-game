<?php

namespace Controller;

use App\Services\Language\ILanguageService;
use App\Support\Constants\RouteNames\RouteNamesPublic;
use Illuminate\Support\Facades\Route;
use Mockery;
use Tests\TestCase;

class LanguageControllerTest extends TestCase
{
    /** @test */
    public function it_sets_locale_cookie_and_redirects_back_if_language_supported(): void
    {
        $service = Mockery::mock(ILanguageService::class);
        $service->shouldReceive('isSupported')->with('sk')->once()->andReturnTrue();
        $this->app->instance(ILanguageService::class, $service);

        $response = $this->withHeader('referer', '/previous-page')->get('/lang/sk');

        $response->assertRedirect('/previous-page');
        $response->assertCookie('locale', 'sk');
    }

    /** @test */
    public function it_does_not_set_cookie_if_language_not_supported(): void
    {
        $service = Mockery::mock(ILanguageService::class);
        $service->shouldReceive('isSupported')->with('xx')->once()->andReturnFalse();
        $this->app->instance(ILanguageService::class, $service);

        Route::get('/', fn () => 'home')->name(RouteNamesPublic::HOME); // fallback route

        $response = $this->get('/lang/xx');

        $response->assertRedirect(route(RouteNamesPublic::HOME));
        $this->assertFalse(
            collect($response->headers->getCookies())
                ->pluck('name')
                ->contains('locale'),
            'The locale cookie should not be present.'
        );
    }
}
