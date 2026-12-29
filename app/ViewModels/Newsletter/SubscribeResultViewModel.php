<?php

namespace App\ViewModels\Newsletter;

use App\ViewModels\BaseViewModel;

/**
 * Class SubscribeResultViewModel
 *
 * Represents the outcome of a newsletter subscription attempt.
 * Contains only a success flag; presentation logic (messages, icons, etc.)
 * should be handled by the corresponding Presenter.
 */
class SubscribeResultViewModel extends BaseViewModel implements ISubscribeResultViewModel
{
    /**
     * @param bool $success Whether the subscription attempt was successful.
     */
    public function __construct(public readonly bool $success)
    {
    }
}
