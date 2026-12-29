<?php

namespace Tests\Unit\Services;

use App\Services\Rulebook\RulebookService;
use App\Support\Filesystem\Rulebook\IRulebookFileLocator;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Tests\TestCase;

/**
 * Class RulebookServiceTest
 *
 * Unit tests for the RulebookService which is responsible for
 * returning localized rulebook PDF responses.
 */
class RulebookServiceTest extends TestCase
{
    /**
     * Test that the service returns a valid BinaryFileResponse
     * when a valid file path is returned from the file locator.
     *
     * This simulates a real file being served from the public directory.
     * The test:
     * - Creates a fake PDF file
     * - Mocks the IRulebookFileLocator to return that path
     * - Asserts that a BinaryFileResponse is returned with correct headers
     *
     * @return void
     */
    public function test_returns_binary_file_response(): void
    {
        // Arrange
        $fakePdf = public_path('tests/test.pdf');
        file_put_contents($fakePdf, 'pdf content');

        $mockLocator = $this->createMock(IRulebookFileLocator::class);
        $mockLocator->method('locate')->willReturn($fakePdf);

        $service = new RulebookService($mockLocator);

        // Act
        $response = $service->getRulebookResponse();

        // Assert
        $this->assertInstanceOf(BinaryFileResponse::class, $response);
        $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
    }
}
