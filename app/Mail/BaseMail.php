<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Class BaseMail
 *
 * Shared base functionality for all application emails.
 */
abstract class BaseMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Abstract subject for email.
     *
     * @return string
     */
    abstract protected function subjectText(): string;

    /**
     * Abstract view path.
     *
     * @return string
     */
    abstract protected function viewPath(): string;

    /**
     * Default build method for all emails.
     *
     * @return $this
     */
    public function build(): static
    {
        return $this->subject($this->subjectText())
            ->view($this->viewPath())
            ->with($this->viewData());
    }

    /**
     * View data passed to Blade.
     *
     * @return array<string, mixed>
     */
    protected function viewData(): array
    {
        return [];
    }
}
