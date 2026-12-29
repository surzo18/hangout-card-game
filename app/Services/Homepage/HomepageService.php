<?php

namespace App\Services\Homepage;

use App\Repositories\Product\IProductRepository;
use App\Repositories\Settings\ISettingsRepository;
use App\Services\BaseService;
use App\ViewModels\HomePage\HomePageViewModel;

/**
 * Class HomepageService
 *
 * Responsible for assembling data required to render the homepage,
 * such as global settings and the featured product.
 */
final class HomepageService extends BaseService implements IHomepageService
{
    /**
     * @param ISettingsRepository $settingsRepository Repository for retrieving application settings.
     * @param IProductRepository $productRepository Repository for retrieving product data.
     */
    public function __construct(
        private readonly ISettingsRepository $settingsRepository,
        private readonly IProductRepository $productRepository
    ) {}

    /**
     * Build the ViewModel for the homepage, containing settings and featured product.
     *
     * @return HomePageViewModel
     */
    public function getViewModel(): HomePageViewModel
    {
        return HomePageViewModel::fromRepositories($this->settingsRepository, $this->productRepository);
    }
}
