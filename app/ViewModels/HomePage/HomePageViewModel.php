<?php

namespace App\ViewModels\HomePage;

use App\Models\Product\Product;
use App\Repositories\Product\IProductRepository;
use App\Repositories\Settings\ISettingsRepository;
use App\Support\Enums\SettingsEnum;
use App\ViewModels\BaseViewModel;
use Illuminate\Support\Collection;

/**
 * Class HomePageViewModel
 *
 * ViewModel for the homepage, encapsulating all data required by the home view.
 *
 * @package App\ViewModels\HomePage
 *
 * @property Collection<string, mixed> $settings Key-value collection of settings
 * @property Product|null $product Featured product to be displayed
 */
final class HomePageViewModel extends BaseViewModel
{
    /**
     * Create a new instance from repositories.
     *
     * @param ISettingsRepository $settingsRepo Repository for fetching settings
     * @param IProductRepository $productRepo Repository for fetching products
     * @return self
     */
    public static function fromRepositories(
        ISettingsRepository $settingsRepo,
        IProductRepository $productRepo
    ): self {
        return new self(
            settings: collect($settingsRepo->getValuesByKeys(SettingsEnum::cases())),
            product: $productRepo->getFeatured(1)->first()
        );
    }

    /**
     * HomePageViewModel constructor.
     *
     * @param Collection<string, mixed> $settings Mapped settings
     * @param Product|null $product Featured product
     */
    public function __construct(
        public Collection $settings,
        public ?Product $product
    ) {}
}
