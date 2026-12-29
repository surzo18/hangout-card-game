<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendNewsletterRequest;
use App\Presenters\Admin\Newsletter\NewsletterIndexPresenter;
use App\Services\Newsletter\INewsletterService;
use App\Services\Newsletter\NewsletterService;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use App\Support\Constants\ViewNames\Admin\ViewNamesAdmin;
use App\Support\Enums\FlashType;
use App\ViewModels\Admin\Newsletter\NewsletterIndexViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Class AdminNewsletterController
 *
 * Handles newsletter subscriber management within the admin panel.
 * Allows administrators to view, activate/deactivate, and delete newsletter subscriptions.
 */
class AdminNewsletterController extends Controller
{

    /**
     * @param NewsletterService $newsletterService
     */
    public function __construct(protected readonly INewsletterService $newsletterService) {}

    /**
     * Display a list of newsletter subscribers.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        // Todo: custom request
        $filters = $request->only(['email', 'is_active']);
        $newsletters = $this->newsletterService->getNewsletters($filters);

        $viewModel = new NewsletterIndexViewModel($newsletters);
        $presenter = new NewsletterIndexPresenter($viewModel);

        return $this->viewWithPresenter(ViewNamesAdmin::NEWSLETTERS, $presenter);
    }

    /**
     * Toggle the active status of a newsletter subscription.
     *
     * @param string $id
     * @return RedirectResponse
     */
    public function toggleStatus(string $id): RedirectResponse
    {
        $updated = $this->newsletterService->toggleActive($id);

        return redirect()->route(RouteNamesAdmin::NEWSLETTERS)
            ->with(
                $updated ? FlashType::SUCCESS->value : FlashType::ERROR->value,
                $updated ? __('Subscription status updated.') : __('Failed to update subscription status.')
            );
    }

    /**
     * Delete a newsletter subscriber.
     *
     * @param string $id
     * @return RedirectResponse
     */
    public function destroy(string $id): RedirectResponse
    {
        $deleted = $this->newsletterService->deleteSubscription($id);

        return redirect()->route(RouteNamesAdmin::NEWSLETTERS)
            ->with(
                $deleted ? FlashType::SUCCESS->value : FlashType::ERROR->value,
                $deleted ? __('Subscriber removed successfully.') : __('Failed to remove subscriber.')
            );
    }

    /**
     * @return View
     */
    public function showSendNewsletterForm(): View
    {
        return view(ViewNamesAdmin::NEWSLETTERS_SEND);
    }

    /**
     * Handle the newsletter sending process.
     *
     * @param SendNewsletterRequest $request
     * @return RedirectResponse
     */
    public function sendNewsletter(SendNewsletterRequest $request): RedirectResponse
    {
        $attributes = $request->validated();

        $sent = $this->newsletterService->sendNewsletter(
            $attributes['subject'],
            $attributes['message'],
            (bool) $attributes['send_to_all']
        );

        if ($sent) {
            return redirect()->route(RouteNamesAdmin::NEWSLETTERS)->with('success', 'Newsletter sent successfully!');
        }

        return redirect()->route(RouteNamesAdmin::NEWSLETTERS_SEND)->withErrors(['error' => 'Failed to send newsletter.']);
    }
}
