<?php

namespace Tests\Unit\Repositories;

use App\Models\Newsletter\Newsletter;
use App\Repositories\Newsletter\NewsletterRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * @covers \App\Repositories\Newsletter\NewsletterRepository
 * @group newsletter
 */
class NewsletterRepositoryTest extends TestCase
{
    use RefreshDatabase;

    protected NewsletterRepository $repository;

    /**
     * Setup before each test.
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new NewsletterRepository(new Newsletter());
    }

    /**
     * @test
     * It filters newsletters by email and is_active status.
     */
    public function test_it_filters_by_email_and_status(): void
    {
        Newsletter::factory()->create([
            Newsletter::EMAIL => 'test@example.com',
            Newsletter::IS_ACTIVE => true,
        ]);

        Newsletter::factory()->create([
            Newsletter::EMAIL => 'other@example.com',
            Newsletter::IS_ACTIVE => false,
        ]);

        $result = $this->repository->getFiltered([
            Newsletter::EMAIL => 'test@example.com',
            Newsletter::IS_ACTIVE => true,
        ]);

        $this->assertCount(1, $result);
        $this->assertEquals('test@example.com', $result->first()->email);
    }

    /**
     * @test
     * It finds a newsletter by email.
     */
    public function test_it_finds_by_email(): void
    {
        Newsletter::factory()->create([
            Newsletter::EMAIL => 'findme@example.com',
        ]);

        $found = $this->repository->findByEmail('findme@example.com');

        $this->assertNotNull($found);
        $this->assertEquals('findme@example.com', $found->email);
    }

    /**
     * @test
     * It returns only active recipient emails.
     */
    public function test_it_returns_recipients_active_only(): void
    {
        Newsletter::factory()->create([Newsletter::EMAIL => 'active@example.com', Newsletter::IS_ACTIVE => true]);
        Newsletter::factory()->create([Newsletter::EMAIL => 'inactive@example.com', Newsletter::IS_ACTIVE => false]);

        $recipients = $this->repository->getRecipientEmails();

        $this->assertCount(1, $recipients);
        $this->assertTrue($recipients->contains('active@example.com'));
    }

    /**
     * @test
     * It includes FROM_ORDER recipients when specified.
     */
    public function test_it_returns_recipients_including_from_order(): void
    {
        Newsletter::factory()->create([
            Newsletter::EMAIL => 'order@example.com',
            Newsletter::IS_ACTIVE => false,
            Newsletter::FROM_ORDER => true,
        ]);

        $recipients = $this->repository->getRecipientEmails(true);

        $this->assertTrue($recipients->contains('order@example.com'));
    }
}
