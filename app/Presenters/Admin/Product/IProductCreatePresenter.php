<?php

namespace App\Presenters\Admin\Product;

use App\Presenters\IBasePresenter;

/**
 * Interface IProductCreatePresenter
 *
 * Defines contract for presenting data on the product creation page.
 */
interface IProductCreatePresenter extends IBasePresenter
{
    /**
     * Get the headline text for the product creation form.
     *
     * @return string
     */
    public function headline(): string;
}
