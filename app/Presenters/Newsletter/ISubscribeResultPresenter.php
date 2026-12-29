<?php

namespace App\Presenters\Newsletter;

use App\Presenters\IBasePresenter;
use App\Support\Utils\Toast;

/**
 * Interface ISubscribeResultPresenter
 *
 * Defines the contract for presenting newsletter subscription results.
 */
interface ISubscribeResultPresenter extends IBasePresenter
{
    /**
     * Convert the view model state to a Toast notification.
     *
     * @return Toast
     */
    public function toToast(): Toast;
}
