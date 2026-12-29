<?php

namespace App\Exceptions;

use App\Support\Utils\Localization;
use Exception;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

/**
 * Class Handler
 *
 * Handles application exceptions and renders custom or default error responses.
 */
class Handler extends ExceptionHandler
{
    /**
     * Exceptions that should not be reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [];

    /**
     * Inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Map of custom error views and localization keys.
     *
     * @var array<int, array{string, string}>
     */
    protected const CUSTOM_ERROR_VIEWS = [
        404 => ['errors.error_404_title', 'errors.error_404_message'],
        429 => ['errors.error_429_title', 'errors.error_429_message'],
        500 => ['errors.error_500_title', 'errors.error_500_message'],
    ];

    /**
     * Register exception handling callbacks.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            // Custom reporting logic can go here
        });
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param Request $request
     * @param Throwable $e
     * @return Response
     * @throws Throwable
     */
    public function render($request, Throwable $e): Response
    {
        $this->ensureLocaleIsSet();

        if ($e instanceof TokenMismatchException) {
            return $this->handleTokenMismatch($request);
        }

        if ($e instanceof ValidationException) {
            return $this->handleValidationException($request, $e);
        }

        if ($e instanceof HttpException) {
            return $this->renderHttpException($e);
        }

        return $this->renderGeneric($request, $e);
    }

    /**
     * Ensure that locale is set based on cookies or config.
     *
     * @return void
     */
    protected function ensureLocaleIsSet(): void
    {
        try {
            Localization::setLocale();
        } catch (Exception $localeException) {
            Log::error('Locale setting failed', ['error' => $localeException->getMessage()]);
            app()->setLocale(config('app.fallback_locale', 'en'));
        }
    }

    /**
     * Handle TokenMismatchException (CSRF token expired).
     *
     * @param Request $request
     * @return Response
     */
    protected function handleTokenMismatch(Request $request): Response
    {
        return redirect()
            ->back()
            ->withInput()
            ->withErrors(['session_expired' => __('errors.session_expired')]);
    }

    /**
     * Handle validation errors in JSON responses.
     *
     * @param Request $request
     * @param ValidationException $e
     * @return Response
     * @throws Throwable
     */
    protected function handleValidationException(Request $request, ValidationException $e): Response
    {
        if (! $request->expectsJson()) {
            return parent::render($request, $e);
        }

        Log::debug('Validation failed (JSON)', [
            'errors' => $e->errors(),
            'url' => $request->fullUrl(),
            'user' => $request->user()?->id,
        ]);

        return response()->json([
            'message' => __('errors.validation_failed'),
            'errors'  => $e->errors(),
        ], 422);
    }

    /**
     * Render HTTP-specific exceptions (404, 429, 500).
     *
     * @param HttpExceptionInterface $e
     * @return Response
     * @throws Throwable
     */
    protected function renderHttpException(HttpExceptionInterface $e): Response
    {
        $status = $e->getStatusCode();

        if (array_key_exists($status, self::CUSTOM_ERROR_VIEWS)) {
            return $this->renderCustomErrorView($status, $e);
        }

        return parent::renderHttpException($e);
    }

    /**
     * Render a predefined error view with localized messages.
     *
     * @param int       $status
     * @param Throwable $e
     * @return Response
     */
    protected function renderCustomErrorView(int $status, Throwable $e): Response
    {
        [$titleKey, $messageKey] = self::CUSTOM_ERROR_VIEWS[$status];

        if ($status === 500) {
            Log::error('Exception encountered', ['exception' => $e]);
        }

        return response()->view('pages.errors.error', [
            'status'        => $status,
            'titleMessage'  => __($titleKey),
            'message'       => __($messageKey),
        ], $status);
    }

    /**
     * Render fallback generic exception if not otherwise handled.
     *
     * @param Request $request
     * @param Throwable $e
     * @return Response
     * @throws Throwable
     */
    protected function renderGeneric(Request $request, Throwable $e): Response
    {
        Log::error('Unhandled Exception', ['exception' => $e]);

        return parent::render($request, $e);
    }
}
