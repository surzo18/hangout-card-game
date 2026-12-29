<?php

namespace App\Presenters\Admin\Product;

use App\Presenters\BasePresenter;
use App\ViewModels\Admin\Product\ProductCreateViewModel;

/**
 * Class ProductCreatePresenter
 *
 * Handles presentation logic for the product creation form in the admin panel.
 * Responsible for providing UI-specific content like localized headlines.
 */
class ProductCreatePresenter extends BasePresenter implements IProductCreatePresenter
{
    /**
     * ProductCreatePresenter constructor.
     *
     * @param ProductCreateViewModel $viewModel ViewModel containing the data for the creation form.
     */
    public function __construct(ProductCreateViewModel $viewModel)
    {
        parent::__construct($viewModel);
    }

    /**
     * Get the headline text displayed above the product creation form.
     *
     * @return string Localized headline text.
     */
    public function headline(): string
    {
        return __('Create New Product');
    }
}
