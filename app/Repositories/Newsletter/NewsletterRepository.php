<?php

namespace App\Repositories\Newsletter;

use App\Models\Newsletter\Newsletter;
use App\Repositories\WriteableModelRepository;
use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;

/**
 * Class NewsletterRepository
 *
 * Handles newsletter-related database operations.
 *
 * @package App\Repositories\NewsletterRepository
 */
class NewsletterRepository extends WriteableModelRepository implements INewsletterRepository
{
    /**
     * Get paginated newsletters filtered by email and activity.
     *
     * @param array $filters ['email' => string|null, 'is_active' => bool|null]
     * @param string $sortOrder Sort direction ('asc' or 'desc')
     * @return LengthAwarePaginator
     */
    public function getFiltered(array $filters, string $sortOrder = 'desc'): LengthAwarePaginator
    {
        $query = $this->query();

        if (array_key_exists(Newsletter::EMAIL, $filters) && filled($filters[Newsletter::EMAIL])) {
            $query->where(Newsletter::EMAIL, $filters[Newsletter::EMAIL]);
        }

        if (array_key_exists(Newsletter::IS_ACTIVE, $filters)) {
            $query->where(Newsletter::IS_ACTIVE, $filters[Newsletter::IS_ACTIVE]);
        }

        return $query
            ->orderBy(Newsletter::CREATED_AT, $sortOrder)
            ->paginate(10);
    }


    /**
     * Find a subscriber by email address.
     *
     * @param string $email
     * @return Newsletter|null
     */
    public function findByEmail(string $email): ?Newsletter
    {
        return $this->query()
            ->where(Newsletter::EMAIL, $email)
            ->first();
    }

    /**
     * Get email recipients for newsletter.
     *
     * @param bool $includeAll Whether to include users who ordered but are not subscribed.
     * @return Collection<string> List of email addresses.
     */
    public function getRecipientEmails(bool $includeAll = false): Collection
    {
        $query = $this->query()
            ->select(Newsletter::EMAIL)
            ->distinct();

        if ($includeAll) {
            $query->where($this->includeSubscribersOrFromOrder());
        } else {
            $query->where(Newsletter::IS_ACTIVE, true);
        }

        return $query->pluck(Newsletter::EMAIL);
    }

    /**
     * Get where clause that includes either active subscribers or those from orders.
     *
     * @return Closure
     */
    protected function includeSubscribersOrFromOrder(): Closure
    {
        return function ($query) {
            $query->where(Newsletter::IS_ACTIVE, true)
                ->orWhere(Newsletter::FROM_ORDER, true);
        };
    }
}
