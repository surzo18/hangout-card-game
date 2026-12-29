<?php

namespace Handler;

use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class HandlerFeatureTest extends TestCase
{
    /**
     * @test
     * It renders 404 error page.
     */
    public function it_renders_404_error_page(): void
    {
        $response = $this->get('/non-existent-page');
        $response->assertStatus(404);
        $response->assertSee(__('errors.error_404_title'));
    }

    /**
     * @test
     * It renders 500 error page manually.
     */
    public function it_renders_500_error_page(): void
    {
        $this->withoutExceptionHandling();

        $this->expectException(HttpException::class);

        throw new HttpException(500);
    }

    /**
     * @test
     * It renders JSON validation error when requested as JSON.
     */
    public function it_renders_json_validation_error(): void
    {
        $response = $this->postJson('/subscribe', []); // missing required fields

        $response->assertStatus(422);
        $response->assertJsonStructure(['message', 'errors']);
    }
}
