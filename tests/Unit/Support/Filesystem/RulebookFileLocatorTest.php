<?php

namespace Tests\Unit\Support\Filesystem;

use App\Support\Filesystem\Rulebook\RulebookFileLocator;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TestCase;

/**
 * Class RulebookFileLocatorTest
 *
 * Unit tests for RulebookFileLocator which resolves localized rulebook
 * PDF files with fallback support.
 */
class RulebookFileLocatorTest extends TestCase
{
    protected string $basePath = 'tests/test-pdfs';
    protected string $defaultFile = 'RULEBOOK_ENG.pdf';

    /**
     * Create dummy PDF files in a fake public path directory for testing.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        $publicPath = public_path($this->basePath);
        if (!is_dir($publicPath)) {
            mkdir($publicPath, 0777, true);
        }

        file_put_contents("{$publicPath}/RULEBOOK_SK.pdf", 'dummy sk');
        file_put_contents("{$publicPath}/{$this->defaultFile}", 'dummy eng');
    }

    /**
     * Test that the locator returns the localized rulebook file if it exists.
     *
     * @return void
     */
    public function test_returns_localized_file_if_exists(): void
    {
        $locator = new RulebookFileLocator($this->basePath, $this->defaultFile);
        $path = $locator->locate('sk');

        $this->assertStringContainsString('RULEBOOK_SK.pdf', $path);
        $this->assertFileExists($path);
    }

    /**
     * Test that the locator falls back to the default file when
     * the localized version does not exist.
     *
     * @return void
     */
    public function test_falls_back_to_default_if_localized_missing(): void
    {
        $locator = new RulebookFileLocator($this->basePath, $this->defaultFile);
        $path = $locator->locate('cz');

        $this->assertStringContainsString($this->defaultFile, $path);
        $this->assertFileExists($path);
    }

    /**
     * Test that the locator throws a NotFoundHttpException
     * if no rulebook files are found at all.
     *
     * @return void
     */
    public function test_throws_exception_if_no_files_exist(): void
    {
        $locator = new RulebookFileLocator('invalid_path', 'notfound.pdf');
        $this->expectException(NotFoundHttpException::class);

        $locator->locate('en');
    }
}
