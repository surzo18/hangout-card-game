<?php

namespace Tests\Unit\Services;

use App\Models\Product\Product;
use App\Repositories\Product\IProductRepository;
use App\Repositories\Settings\ISettingsRepository;
use App\Services\Homepage\HomepageService;
use App\Support\Enums\SettingsEnum;
use App\ViewModels\HomePage\HomePageViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\MockObject\MockObject;
use Tests\TestCase;

/**
 * Class HomepageServiceTest
 *
 * Tests that HomepageService correctly constructs a HomePageViewModel
 * using mocked repositories for settings and products.
 */
class HomepageServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_view_model_returns_expected_instance(): void
    {
        $expectedSettings = [
            SettingsEnum::ALLOW_PURCHASES->value   => true,
            SettingsEnum::DISCOUNTS_ENABLED->value => false,
            SettingsEnum::PRODUCT_PRICE->value     => 19.99,
        ];

        // Arrange
        $mockProduct = Product::factory()->make(['sku' => 'HANGOUT']);

        /** @var ISettingsRepository&MockObject $settingsRepo */
        $settingsRepo = $this->createMock(ISettingsRepository::class);
        $settingsRepo->expects($this->once())
            ->method('getValuesByKeys')
            ->with(SettingsEnum::cases())
            ->willReturn($expectedSettings);

        /** @var IProductRepository&MockObject $productRepo */
        $productRepo = $this->createMock(IProductRepository::class);
        $productRepo->expects($this->once())
            ->method('getFeatured')
            ->with(1)
            ->willReturn(collect([$mockProduct]));

        $service = new HomepageService($settingsRepo, $productRepo);

        // Act
        $viewModel = $service->getViewModel();

        // Assert
        $this->assertInstanceOf(HomePageViewModel::class, $viewModel);
        $this->assertSame(
            $expectedSettings[SettingsEnum::ALLOW_PURCHASES->value],
            $viewModel->settings[SettingsEnum::ALLOW_PURCHASES->value]
        );
        $this->assertEquals($mockProduct, $viewModel->product);
    }
}
