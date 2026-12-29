<?php

namespace App\Presenters\HomePage;

use App\Presenters\BasePresenter;

/**
 * Class HomePagePresenter
 *
 * Presenter responsible for exposing homepage data to Blade views.
 */
final class HomePagePresenter extends BasePresenter implements IHomePagePresenter
{
    /**
     * Get a setting value by key from the ViewModel.
     *
     * @param string $key
     * @return mixed|null
     */
    public function setting(string $key): mixed
    {
        return $this->getViewModel()->settings->get($key);
    }
}
