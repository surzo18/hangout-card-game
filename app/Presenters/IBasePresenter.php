<?php

namespace App\Presenters;

use App\ViewModels\IBaseViewModel;

interface IBasePresenter
{
    /**
     * Return the underlying ViewModel associated with the presenter.
     */
    public function getViewModel(): IBaseViewModel;
}
