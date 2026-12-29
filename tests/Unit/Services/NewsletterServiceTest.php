<?php

namespace Tests\Unit\Services;

use App\Models\Newsletter\Newsletter;
use App\Repositories\Newsletter\INewsletterRepository;
use App\Services\Newsletter\NewsletterService;
use EmailChecker\EmailChecker;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Mockery;
use Tests\TestCase;

/**
 * Class NewsletterServiceTest
 *
 * Unit tests for the NewsletterService, verifying its ability to handle subscriptions
 * including validation, creation, reactivation, and filtered retrieval.
 *
 * @covers \App\Services\Newsletter\NewsletterService
 */
class NewsletterServiceTest extends TestCase
{
    /**
     * It should not subscribe when the email is invalid.
     *
     * @return void
     */
    public function test_does_not_subscribe_invalid_email(): void
    {
        $emailChecker = Mockery::mock(EmailChecker::class);
        $emailChecker->shouldReceive('isValid')->with('invalid@example.com')->once()->andReturn(false);

        $repo = Mockery::mock(INewsletterRepository::class);

        $service = new NewsletterService($repo, $emailChecker);

        $this->assertFalse($service->subscribe('invalid@example.com'));
    }

    /**
     * It should reactivate an existing newsletter entry if the email is valid and found.
     *
     * @return void
     */
    public function test_reactivates_existing_newsletter(): void
    {
        $email = 'user@example.com';
        $newsletter = new Newsletter([Newsletter::EMAIL => $email]);

        $emailChecker = Mockery::mock(EmailChecker::class);
        $emailChecker->shouldReceive('isValid')->with($email)->once()->andReturn(true);

        $repo = Mockery::mock(INewsletterRepository::class);
        $repo->shouldReceive('findByEmail')->with($email)->once()->andReturn($newsletter);
        $repo->shouldReceive('update')->with($newsletter, Mockery::type('array'))->once()->andReturn(true);

        $service = new NewsletterService($repo, $emailChecker);

        $this->assertTrue($service->subscribe($email));
    }

    /**
     * It should create a new subscription if the email is valid and not already subscribed.
     *
     * @return void
     */
    public function test_creates_new_subscription(): void
    {
        $email = 'new@example.com';

        $emailChecker = Mockery::mock(EmailChecker::class);
        $emailChecker->shouldReceive('isValid')->with($email)->once()->andReturn(true);

        $repo = Mockery::mock(INewsletterRepository::class);
        $repo->shouldReceive('findByEmail')->with($email)->once()->andReturn(null);
        $repo->shouldReceive('create')->with(Mockery::type('array'))->once()->andReturn(new Newsletter());

        $service = new NewsletterService($repo, $emailChecker);

        $this->assertTrue($service->subscribe($email));
    }

    /**
     * It should return a paginated list of newsletters using filters.
     *
     * @return void
     */
    public function test_gets_paginated_newsletters(): void
    {
        $filters = ['email' => 'foo@example.com'];
        $order = 'asc';

        $repo = Mockery::mock(INewsletterRepository::class);
        $repo->shouldReceive('getFiltered')->with($filters, $order)->once()->andReturn(Mockery::mock(LengthAwarePaginator::class));

        $service = new NewsletterService($repo, Mockery::mock(EmailChecker::class));

        $result = $service->getNewsletters($filters, $order);
        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
    }
}
