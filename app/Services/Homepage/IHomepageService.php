<?php

namespace App\Services\Homepage;

use App\Services\IBaseService;
use App\ViewModels\IBaseViewModel;

interface IHomepageService extends IBaseService
{
    /**
     * Return the default view model for this service.
     *
     * @return IBaseViewModel
     */
    public function getViewModel(): IBaseViewModel;
}
