<?php

namespace App\Presenters\HomePage;

use App\Presenters\IBasePresenter;

/**
 * Interface IHomePagePresenter
 *
 * Defines the contract for the homepage presenter.
 */
interface IHomePagePresenter extends IBasePresenter
{
    /**
     * Get a setting value by key.
     *
     * @param string $key
     * @return mixed
     */
    public function setting(string $key): mixed;
}
