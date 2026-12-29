<?php

namespace Tests\Feature\Controller\Admin;

use App\Models\User\User;
use App\Models\Newsletter\Newsletter;
use App\Services\Newsletter\INewsletterService;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use App\Support\Constants\ViewNames\Admin\ViewNamesAdmin;
use App\Support\Enums\FlashType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class AdminNewsletterControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = User::factory()->create([
            User::IS_ADMIN => true,
        ]);

        $this->actingAs($admin);
    }

    /** @test */
    public function it_displays_paginated_newsletter_list(): void
    {
        Newsletter::factory()->count(10)->create();

        $response = $this->get(route(RouteNamesAdmin::NEWSLETTERS));

        $response->assertOk();
        $response->assertViewIs(ViewNamesAdmin::NEWSLETTERS);
        $response->assertSee(Newsletter::first()->email);
    }

    /** @test */
    public function it_toggles_newsletter_status_successfully(): void
    {
        $newsletter = Newsletter::factory()->create(['is_active' => true]);

        $response = $this->patch(route(RouteNamesAdmin::NEWSLETTERS_TOGGLE, $newsletter->id));

        $response->assertRedirect(route(RouteNamesAdmin::NEWSLETTERS));
        $response->assertSessionHas(FlashType::SUCCESS->value, 'Subscription status updated.');
        $this->assertDatabaseHas(Newsletter::TABLE, [
            Newsletter::ID => $newsletter->id,
            Newsletter::IS_ACTIVE => false,
        ]);
    }

    /** @test */
    public function it_handles_invalid_toggle_gracefully(): void
    {
        $nonExistingId = 'non-existent-id';

        $response = $this->patch(route(RouteNamesAdmin::NEWSLETTERS_TOGGLE, $nonExistingId));

        $response->assertRedirect();
        $response->assertSessionHas(FlashType::ERROR->value, __('Failed to update subscription status.'));
    }

    /** @test */
    public function it_deletes_a_newsletter_subscription_successfully(): void
    {
        $newsletter = Newsletter::factory()->create();

        $response = $this->delete(route(RouteNamesAdmin::NEWSLETTERS_DESTROY, $newsletter->id));

        $response->assertRedirect(route(RouteNamesAdmin::NEWSLETTERS));
        $response->assertSessionHas(FlashType::SUCCESS->value, 'Subscriber removed successfully.');
        $this->assertDatabaseMissing(Newsletter::TABLE, [
            Newsletter::ID => $newsletter->id,
        ]);
    }

    /** @test */
    public function it_handles_failed_deletion_of_newsletter_subscription(): void
    {
        $invalidId = 'non-existent-id';

        $response = $this->delete(route(RouteNamesAdmin::NEWSLETTERS_DESTROY, $invalidId));

        $response->assertRedirect();
        $response->assertSessionHas(FlashType::ERROR->value, 'Failed to remove subscriber.');
    }

    /** @test */
    public function it_displays_the_send_newsletter_form(): void
    {
        $response = $this->get(route(RouteNamesAdmin::NEWSLETTERS_SEND));

        $response->assertOk();
        $response->assertViewIs(ViewNamesAdmin::NEWSLETTERS_SEND);
    }

    /** @test */
    public function it_sends_newsletter_and_redirects_with_success(): void
    {
        Newsletter::factory()->count(3)->create([
            Newsletter::IS_ACTIVE => true,
        ]);

        $response = $this->post(route(RouteNamesAdmin::NEWSLETTERS_SEND), [
            'subject' => 'Weekly Update',
            'message' => 'Here is your weekly update!',
            'send_to_all' => false,
        ]);

        $response->assertRedirect(route(RouteNamesAdmin::NEWSLETTERS));
        $response->assertSessionHas('success', 'Newsletter sent successfully!');
    }

    /** @test */
    public function it_fails_to_send_newsletter_and_redirects_back(): void
    {
        $mock = Mockery::mock(INewsletterService::class);
        $mock->shouldReceive('sendNewsletter')->andReturnFalse();
        $this->app->instance(INewsletterService::class, $mock);

        $response = $this->post(route(RouteNamesAdmin::NEWSLETTERS_SEND), [
            'subject' => 'Failed',
            'message' => 'Should not send',
            'send_to_all' => true,
        ]);

        $response->assertRedirect(route(RouteNamesAdmin::NEWSLETTERS_SEND));
        $response->assertSessionHasErrors(['error' => 'Failed to send newsletter.']);
    }
}
