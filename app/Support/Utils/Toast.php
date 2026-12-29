<?php

namespace App\Support\Utils;

use App\Support\Enums\ToastType;
use Illuminate\Support\Facades\Session;
use JetBrains\PhpStorm\ArrayShape;
use JsonSerializable;

/**
 * Class Toast
 *
 * Represents a toast notification with message, type, and icon.
 */
class Toast implements JsonSerializable
{
    /**
     * Session key under which toast notifications are stored.
     */
    public const TOAST_SESSION_KEY = 'toasts';

    private ToastType $type;
    private string $message;
    private ?string $icon;

    /**
     * Toast constructor.
     *
     * @param string $message The toast message text.
     * @param ToastType $type The toast type (success, error, info, warning).
     * @param string|null $icon Optional icon for the toast.
     */
    public function __construct(string $message, ToastType $type, ?string $icon = null)
    {
        $this->message = $message;
        $this->type = $type;
        $this->icon = $icon;
    }

    /**
     * Creates a success toast.
     *
     * @param string $message
     * @param string|null $icon
     * @return self
     */
    public static function success(string $message, ?string $icon = null): self
    {
        return new self($message, ToastType::SUCCESS, $icon ?? 'fas fa-check-circle');
    }

    /**
     * Creates an error toast.
     *
     * @param string $message
     * @param string|null $icon
     * @return self
     */
    public static function error(string $message, ?string $icon = null): self
    {
        return new self($message, ToastType::ERROR, $icon ?? 'fas fa-exclamation-circle');
    }

    /**
     * Creates an info toast.
     *
     * @param string $message
     * @param string|null $icon
     * @return self
     */
    public static function info(string $message, ?string $icon = null): self
    {
        return new self($message, ToastType::INFO, $icon ?? 'fas fa-info-circle');
    }

    /**
     * Creates a warning toast.
     *
     * @param string $message
     * @param string|null $icon
     * @return self
     */
    public static function warning(string $message, ?string $icon = null): self
    {
        return new self($message, ToastType::WARNING, $icon ?? 'fas fa-exclamation-triangle');
    }

    /**
     * Store the toast instance into the session (flash).
     *
     * @param self $toast
     * @return void
     */
    public static function addToastToSession(self $toast): void
    {
        $toasts = Session::get(self::TOAST_SESSION_KEY, []);
        $toasts[] = $toast;
        Session::flash(self::TOAST_SESSION_KEY, $toasts);
    }

    /**
     * Get the toast type.
     *
     * @return ToastType
     */
    public function getType(): ToastType
    {
        return $this->type;
    }

    /**
     * Get the toast message.
     *
     * @return string
     */
    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * Get the optional icon.
     *
     * @return string|null
     */
    public function getIcon(): ?string
    {
        return $this->icon;
    }

    /**
     * JSON representation of the toast object.
     *
     * @return array{message: string, type: string, icon: string|null}
     */
    #[ArrayShape(['message' => "string", 'type' => "string", 'icon' => "null|string"])]
    public function jsonSerialize(): array
    {
        return [
            'message' => $this->getMessage(),
            'type' => $this->getType()->value,
            'icon' => $this->getIcon(),
        ];
    }
}
