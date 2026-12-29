<?php

namespace App\Services;

use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * @template TModel of Model
 */
abstract class BaseService implements IBaseService
{
    /**
     * Execute callback and handle exceptions safely.
     *
     * @template TReturn
     * @param Closure(): TReturn $callback
     * @return TReturn|null
     */
    protected function safe(Closure $callback): mixed
    {
        try {
            return $callback();
        } catch (Throwable $e) {
            report($e);
            Log::error("[Service Exception] " . $e->getMessage(), ['exception' => $e]);
            return null;
        }
    }

    /**
     * Validate data against rules or throw exception.
     *
     * @param array<string, mixed> $data
     * @param array<string, mixed> $rules
     * @throws ValidationException
     */
    protected function validateOrFail(array $data, array $rules): void
    {
        Validator::make($data, $rules)->validate();
    }

    /**
     * Log message as service operation.
     *
     * @param string $message
     * @param array<string, mixed> $context
     */
    protected function log(string $message, array $context = []): void
    {
        Log::info("[Service] {$message}", $context);
    }

    /**
     * Transform model to array with optional attributes.
     *
     * @param Model $model
     * @param array<string> $attributes
     * @return array<string, mixed>
     */
    protected function transformToArray(Model $model, array $attributes = []): array
    {
        return $attributes
            ? collect($attributes)->mapWithKeys(fn ($key) => [$key => $model->{$key}])->toArray()
            : $model->toArray();
    }

    /**
     * Prepare a generic response array from model or data.
     *
     * @param Model|array $data
     * @param string|null $message
     * @param bool $success
     * @return array
     */
    protected function respond(Model|array $data, ?string $message = null, bool $success = true): array
    {
        return [
            'data' => $data instanceof Model ? $data->toArray() : $data,
            'message' => $message,
            'success' => $success,
        ];
    }

    /**
     * Authorize a policy or gate.
     *
     * @param string $ability
     * @param mixed ...$arguments
     * @throws AuthorizationException
     */
    protected function authorize(string $ability, ...$arguments): void
    {
        if (! auth()->user()?->can($ability, $arguments)) {
            abort(403, "Unauthorized to perform [{$ability}]");
        }
    }

    /**
     * Dispatch a job or event.
     *
     * @param callable|object $thing
     * @return mixed
     */
    protected function dispatch(callable|object $thing): mixed
    {
        return dispatch($thing);
    }
}
