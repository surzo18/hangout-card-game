<?php

namespace App\Services\Newsletter;

use App\Models\Newsletter\Newsletter;
use App\Repositories\Newsletter\INewsletterRepository;
use EmailChecker\EmailChecker;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Class NewsletterService
 *
 * Handles newsletter subscription logic including creation,
 * reactivation, and retrieval of subscriptions.
 */
class NewsletterService implements INewsletterService
{
    /**
     * NewsletterService constructor.
     *
     * @param INewsletterRepository $newsletterRepository Repository responsible for data persistence.
     * @param EmailChecker $emailChecker Service used to validate email addresses.
     */
    public function __construct(
        protected INewsletterRepository $newsletterRepository,
        protected EmailChecker          $emailChecker
    ) {
    }

    /**
     * Subscribe a new email or reactivate an existing subscription.
     *
     * @param string $email Email address to subscribe.
     * @param bool $fromOrder Whether the subscription is created during an order process.
     * @return bool True on successful subscription or reactivation, false otherwise.
     */
    public function subscribe(string $email, bool $fromOrder = false): bool
    {
        if (! $this->emailChecker->isValid($email)) {
            return false;
        }

        $existing = $this->newsletterRepository->findByEmail($email);
        if ($existing) {
            return $this->reactivate($existing, $fromOrder);
        }

        return $this->create($email, $fromOrder);
    }

    /**
     * Retrieve paginated and filtered newsletter subscriptions.
     *
     * @param array $filters Optional filters, such as email or status.
     * @param string $sortOrder Order direction (e.g. 'asc', 'desc').
     * @return LengthAwarePaginator Paginated result of newsletter subscriptions.
     */
    public function getNewsletters(array $filters, string $sortOrder = 'desc'): LengthAwarePaginator
    {
        return $this->newsletterRepository->getFiltered($filters, $sortOrder);
    }

    /**
     * Create a new newsletter subscription.
     *
     * @param string $email Email address to subscribe.
     * @param bool $fromOrder Whether it originates from an order.
     * @return bool True on success, false on failure.
     */
    protected function create(string $email, bool $fromOrder): bool
    {
        try {
            $this->newsletterRepository->create([
                Newsletter::EMAIL      => $email,
                Newsletter::IS_ACTIVE  => true,
                Newsletter::FROM_ORDER => $fromOrder,
            ]);

            return true;
        } catch (Throwable $e) {
            Log::error('Newsletter create failed', compact('email', 'fromOrder'));
            return false;
        }
    }

    /**
     * Reactivate an existing newsletter subscription.
     *
     * @param Newsletter $newsletter The existing subscriber model.
     * @param bool $fromOrder Whether reactivation is part of an order.
     * @return bool True on successful update, false otherwise.
     */
    protected function reactivate(Newsletter $newsletter, bool $fromOrder): bool
    {
        try {
            return $this->newsletterRepository->update($newsletter, [
                Newsletter::IS_ACTIVE => true,
                Newsletter::FROM_ORDER => $fromOrder,
            ]);
        } catch (Throwable $e) {
            Log::error('Newsletter reactivation failed', ['id' => $newsletter->id]);
            return false;
        }
    }

    /**
     * Toggle the active status of a newsletter subscription.
     *
     * @param string $id
     * @return bool True if update succeeded, false otherwise.
     */
    public function toggleActive(string $id): bool
    {
        $newsletter = $this->newsletterRepository->find($id);

        if (! $newsletter) {
            return false;
        }

        return $this->newsletterRepository->update($newsletter, [
            Newsletter::IS_ACTIVE => ! $newsletter->is_active,
        ]);
    }

    /**
     * Delete a newsletter subscription by ID.
     *
     * @param string $id
     * @return bool True if deleted, false otherwise.
     */
    public function deleteSubscription(string $id): bool
    {
        return $this->newsletterRepository->deleteById($id);
    }

    /**
     * Send a newsletter message to subscribers.
     *
     * @param string $subject
     * @param string $message
     * @param bool $sendToAll
     * @return bool
     */
    public function sendNewsletter(string $subject, string $message, bool $sendToAll): bool
    {
        try {
            $query = $sendToAll
                ? $this->newsletterRepository->getQuery()
                : $this->newsletterRepository->getQuery()->where(Newsletter::IS_ACTIVE, true);

            $emails = $query->pluck(Newsletter::EMAIL)->filter()->unique();

            foreach ($emails as $email) {
                // Todo:
                // Replace this with your actual mail logic (e.g. Notification, Mailable)
                // Mail::to($email)->queue(new NewsletterMailable($subject, $message));
            }

            return true;
        } catch (Throwable $e) {
            Log::error('Newsletter sending failed', [
                'subject' => $subject,
                'send_to_all' => $sendToAll,
                'message' => $e->getMessage(),
            ]);
            return false;
        }
    }

}
