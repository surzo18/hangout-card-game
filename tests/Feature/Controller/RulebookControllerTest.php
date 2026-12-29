<?php

namespace Controller;

use App\Http\Controllers\Rulebook\RulebookController;
use App\Services\Rulebook\RulebookService;
use App\Support\Constants\RouteNames\RouteNamesPublic;
use Illuminate\Support\Facades\Route;
use Mockery;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Tests\TestCase;

/**
 * Class RulebookControllerTest
 *
 * @covers \App\Http\Controllers\Rulebook\RulebookController
 * @group rulebook
 */
class RulebookControllerTest extends TestCase
{
    /**
     * @var string Absolute path to the temporary dummy PDF file.
     */
    private string $dummyPath;

    /**
     * Setup the test environment by creating a dummy PDF file.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->dummyPath = public_path('dummy.pdf');
        file_put_contents($this->dummyPath, '%PDF-1.4 test content');
    }

    /**
     * Clean up the test environment by deleting the dummy file.
     *
     * @return void
     */
    protected function tearDown(): void
    {
        if (file_exists($this->dummyPath)) {
            unlink($this->dummyPath);
        }

        parent::tearDown();
    }

    /**
     * Test that the rulebook endpoint returns a valid PDF file response.
     *
     * @return void
     */
    public function test_it_returns_rulebook_pdf_response(): void
    {
        $mockResponse = new BinaryFileResponse($this->dummyPath);

        $service = Mockery::mock(RulebookService::class);
        $service->shouldReceive('getRulebookResponse')
            ->once()
            ->andReturn($mockResponse);

        $this->app->instance(RulebookService::class, $service);

        Route::get(RouteNamesPublic::RULES, [RulebookController::class, 'show']);

        $response = $this->get(RouteNamesPublic::RULES);

        $response->assertStatus(200);
        $this->assertInstanceOf(BinaryFileResponse::class, $response->baseResponse);
    }
}
