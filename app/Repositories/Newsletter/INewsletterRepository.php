<?php

namespace App\Repositories\Newsletter;

use App\Models\Newsletter\Newsletter;
use App\Repositories\IWriteableModelRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Interface INewsletterRepository
 *
 * Defines newsletter-specific data access operations.
 */
interface INewsletterRepository extends IWriteableModelRepository
{
    /**
     * Get paginated newsletters filtered by email and active status.
     *
     * @param array $filters ['email' => string|null, 'is_active' => bool|null]
     * @param string $sortOrder Sorting direction ('asc' or 'desc')
     * @return LengthAwarePaginator
     */
    public function getFiltered(array $filters, string $sortOrder = 'desc'): LengthAwarePaginator;

    /**
     * Find a newsletter subscriber by email address.
     *
     * @param string $email
     * @return Newsletter|null
     */
    public function findByEmail(string $email): ?Newsletter;

    /**
     * Get distinct newsletter recipient email addresses.
     *
     * @param bool $includeAll Include addresses from orders if true
     * @return Collection<string>
     */
    public function getRecipientEmails(bool $includeAll = false): Collection;
}
