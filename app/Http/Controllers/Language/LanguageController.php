<?php

namespace App\Http\Controllers\Language;

use App\Http\Controllers\Controller;
use App\Services\Language\ILanguageService;
use App\Support\Constants\RouteNames\RouteNamesPublic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

/**
 * Class LanguageController
 *
 * Handles the switching of application languages.
 */
class LanguageController extends Controller
{
    /**
     * @param ILanguageService $languageService
     */
    public function __construct(
        protected ILanguageService $languageService
    ) {}

    /**
     * Switch the application language.
     *
     * @param Request $request
     * @param string $lang The language code to switch to.
     * @return RedirectResponse
     */
    public function switchLang(Request $request, string $lang): RedirectResponse
    {
        if ($this->languageService->isSupported($lang)) {
            Cookie::queue('locale', $lang, 60 * 24 * 30); // 30 days
        }

        return redirect($request->headers->get('referer') ?? route(RouteNamesPublic::HOME));
    }
}
