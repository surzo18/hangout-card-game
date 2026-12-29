<?php

namespace App\Services\Newsletter;

use App\Services\IBaseService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface INewsletterService extends IBaseService
{
    /**
     * Subscribe a new email or reactivate an existing one.
     *
     * @param string $email
     * @param bool $fromOrder
     * @return bool
     */
    public function subscribe(string $email, bool $fromOrder = false): bool;

    /**
     * Retrieve paginated and filtered newsletter records.
     *
     * @param array $filters
     * @param string $sortOrder
     * @return LengthAwarePaginator
     */
    public function getNewsletters(array $filters, string $sortOrder = 'desc'): LengthAwarePaginator;

    public function sendNewsletter(string $subject, string $message, bool $sendToAll): bool;
}
