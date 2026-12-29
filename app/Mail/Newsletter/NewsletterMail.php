<?php

namespace App\Mail\Newsletter;

use App\Mail\BaseMail;
use App\Support\Constants\EmailViewNames\EmailViewNames;

/**
 * Class NewsletterMail
 *
 * Represents a generic email newsletter.
 *
 * @package App\Mail\Newsletter
 */
class NewsletterMail extends BaseMail
{
    /**
     * NewsletterMail constructor.
     *
     * @param string $subjectLine The subject line of the email.
     * @param string $messageContent The message content in the email body.
     */
    public function __construct(
        protected readonly string $subjectLine,
        protected readonly string $messageContent
    ) {}

    /**
     * Get the subject line for the email.
     *
     * @return string
     */
    protected function subjectText(): string
    {
        return $this->subjectLine;
    }

    /**
     * Get the Blade view path for the email.
     *
     * @return string
     */
    protected function viewPath(): string
    {
        return EmailViewNames::NEWSLETTER;
    }

    /**
     * Get the data passed to the Blade view.
     *
     * @return array<string, mixed>
     */
    protected function viewData(): array
    {
        return ['message' => $this->messageContent];
    }
}
