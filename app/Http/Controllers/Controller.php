<?php

namespace App\Http\Controllers;

use App\Presenters\IBasePresenter;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller as BaseController;

/**
 * Class Controller
 *
 * The base controller that all other controllers extend from.
 * Provides authorization, job dispatching, and request validation functionalities.
 */
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * Render a view with a standardized presenter variable.
     *
     * Ensures that all views receive a consistent 'presenter' variable.
     * This maintains a clear separation between data formatting (Presenter)
     * and raw data transport (ViewModel).
     *
     * @param string $view The view path, typically a constant from ViewNames* classes.
     * @param IBasePresenter $presenter The presenter instance passed to the view as 'presenter'.
     *
     * @return View|Factory|Application
     */
    protected function viewWithPresenter(string $view, IBasePresenter $presenter): View|Factory|Application
    {
        return view($view, ['presenter' => $presenter]);
    }
}
