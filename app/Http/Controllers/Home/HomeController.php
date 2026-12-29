<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Presenters\HomePage\HomePagePresenter;
use App\Services\Homepage\IHomepageService;
use App\Support\Constants\ViewNames\ViewNamesPublic;
use Illuminate\View\View;

/**
 * Class HomeController
 *
 * Handles the homepage and static page requests.
 */
final class HomeController extends Controller
{
    /**
     * @param IHomePageService $homePageService
     */
    public function __construct(
        public readonly IHomePageService $homePageService
    )
    {
        $this->middleware('track.source')->only('index');
    }

    /**
     * Show the homepage with settings.
     *
     * Fetches application settings to control discounts, purchases, and product pricing.
     *
     * @return View The homepage view.
     */
    public function index(): View
    {
        $viewModel = $this->homePageService->getViewModel();
        $presenter = new HomePagePresenter($viewModel);

        return $this->viewWithPresenter(ViewNamesPublic::HOME, $presenter);
    }
}
