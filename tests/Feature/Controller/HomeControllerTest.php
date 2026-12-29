<?php

namespace Controller;

use App\Models\Product\Product;
use App\Models\Setting\Setting;
use App\Presenters\HomePage\HomePagePresenter;
use App\Services\Homepage\IHomepageService;
use App\Support\Constants\ViewNames\ViewNamesPublic;
use App\ViewModels\HomePage\HomePageViewModel;
use Tests\TestCase;

/**
 * Class HomePageTest
 *
 * This test verifies that the homepage correctly loads with expected
 * data retrieved from the SettingService and ProductService.
 *
 * It mocks the necessary service dependencies and checks that the
 * controller passes the correct data to the view.
 */
class HomeControllerTest extends TestCase
{
    /**
     * Test that the homepage loads successfully and contains
     * the expected view and view data.
     *
     * It mocks:
     * - SettingService::getAllSettings() to return a predefined settings collection
     * - ProductService::getProductBySKU('Hangout') to return a fake product
     *
     * The test performs a GET request to `/` and asserts:
     * - HTTP status 200
     * - Correct view is rendered
     * - View contains the mocked settings and product data
     *
     * @return void
     */
    public function test_homepage_loads_and_returns_expected_view(): void
    {
        $product = Product::factory()->make();
        $setting = Setting::factory()->make();

        // Arrange
        $viewModel = new HomePageViewModel(
            settings: collect([$setting]),
            product: $product
        );

        $this->mock(IHomepageService::class, function ($mock) use ($viewModel) {
            $mock->shouldReceive('getViewModel')->once()->andReturn($viewModel);
        });

        // Act
        $response = $this->get('/');

        // Assert
        $response->assertStatus(200);
        $response->assertViewIs(ViewNamesPublic::HOME);

        $response->assertViewHas('presenter', fn($presenter) => $presenter instanceof HomePagePresenter &&
            $presenter->getViewModel() === $viewModel
        );
    }

    /** @test */
    public function home_page_contains_cookie_message(): void
    {
        $this->mock(IHomepageService::class, function ($mock) {
            $mock->shouldReceive('getViewModel')->once()->andReturn(new HomePageViewModel(settings: collect(), product: null));
        });

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(__('cookie.message'));
    }
}
