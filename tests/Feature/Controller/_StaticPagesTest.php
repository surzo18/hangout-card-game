<?php

namespace Tests\Feature\Controller;

use App\Support\Constants\RouteNames\RouteNamesPublic;
use Tests\TestCase;

/**
 * @coversNothing
 * @group pages
 */
class _StaticPagesTest extends TestCase
{
    /** @test */
    public function it_shows_the_terms_and_conditions_page(): void
    {
        $response = $this->get(route(RouteNamesPublic::TERMS));
        $response->assertStatus(200);
        $response->assertSee('Kartová hra: Hangout Card Game');
    }
}
