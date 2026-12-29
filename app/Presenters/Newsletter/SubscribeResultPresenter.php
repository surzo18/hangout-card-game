<?php

namespace App\Presenters\Newsletter;

use App\Presenters\BasePresenter;
use App\Support\Utils\Toast;
use App\ViewModels\Newsletter\SubscribeResultViewModel;

/**
 * Class SubscribeResultPresenter
 *
 * Prepares user-facing data for displaying newsletter subscription results.
 * Responsible for generating toast notification content based on the outcome.
 */
class SubscribeResultPresenter extends BasePresenter implements ISubscribeResultPresenter
{
    /**
     * @param SubscribeResultViewModel $vm The view model containing subscription result.
     */
    public function __construct(SubscribeResultViewModel $vm)
    {
        parent::__construct($vm);
    }

    /**
     * Convert the view model state to a Toast notification.
     *
     * @return Toast The toast instance representing success or error message.
     */
    public function toToast(): Toast
    {
        return $this->viewModel->success
            ? Toast::success(trans('offerModal.you_have_been_added'))
            : Toast::error(trans('validation.invalid_email'));
    }
}
