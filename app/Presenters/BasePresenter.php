<?php

namespace App\Presenters;

use App\ViewModels\IBaseViewModel;

/**
 * Class BasePresenter
 *
 * Base implementation of BasePresenterInterface that wraps a ViewModel.
 */
abstract class BasePresenter implements IBasePresenter
{
    /**
     * @var IBaseViewModel
     */
    protected IBaseViewModel $viewModel;

    public function __construct(IBaseViewModel $viewModel)
    {
        $this->viewModel = $viewModel;
    }

    /**
     * Return the wrapped ViewModel.
     *
     * @return IBaseViewModel
     */
    public function getViewModel(): IBaseViewModel
    {
        return $this->viewModel;
    }
}
