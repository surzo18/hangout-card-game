<?php

namespace App\Http\Controllers\Newsletter;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubscribeRequest;
use App\Presenters\Newsletter\SubscribeResultPresenter;
use App\Services\Newsletter\INewsletterService;
use App\Support\Utils\Toast;
use App\ViewModels\Newsletter\SubscribeResultViewModel;
use Illuminate\Http\RedirectResponse;

/**
 * Class NewsletterController
 *
 * Handles newsletter subscriptions.
 */
class NewsletterController extends Controller
{
    /**
     * @param INewsletterService $newsletterService
     */
    public function __construct(protected INewsletterService $newsletterService)
    {
    }

    /**
     * Subscribe a new email to the newsletter.
     *
     * @param SubscribeRequest $request
     * @return RedirectResponse
     */
    public function subscribe(SubscribeRequest $request): RedirectResponse
    {
        $success = $this->newsletterService->subscribe($request->email);

        $viewModel = new SubscribeResultViewModel($success);
        $presenter = new SubscribeResultPresenter($viewModel);

        Toast::addToastToSession($presenter->toToast());

        return redirect()->back();
    }
}
