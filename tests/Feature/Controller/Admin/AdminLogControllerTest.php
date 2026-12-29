<?php

namespace Tests\Feature\Controller\Admin;

use App\Models\User\User;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminLogControllerTest extends TestCase
{
    use RefreshDatabase;

    protected string $logDir;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = User::factory()->create([
            User::IS_ADMIN => true,
        ]);

        $this->actingAs($admin);

        $this->logDir = storage_path('logs');
        File::ensureDirectoryExists($this->logDir);
    }

    protected function tearDown(): void
    {
        File::cleanDirectory($this->logDir);
        parent::tearDown();
    }

    /** @test */
    public function it_clears_log_file_successfully(): void
    {
        $logFile = 'test_clear_' . Str::random(8) . '.log';
        $logPath = $this->logDir . '/' . $logFile;

        file_put_contents($logPath, 'Dummy log');

        $this->assertFileExists($logPath);
        $this->assertNotEmpty(file_get_contents($logPath));

        $response = $this->post(route(RouteNamesAdmin::LOGS_CLEAR), ['log_file' => $logFile]);

        $response->assertRedirect(route(RouteNamesAdmin::LOGS));
        $response->assertSessionHas('success', __('Log file cleared successfully.'));
        $this->assertSame('', file_get_contents($logPath));
    }

    /** @test */
    public function it_displays_log_index_with_available_log_files(): void
    {
        $logFile1 = 'log_test_1.log';
        $logFile2 = 'log_test_2.log';

        File::put($this->logDir . '/' . $logFile1, "Log 1 content");
        File::put($this->logDir . '/' . $logFile2, "Log 2 content");

        $response = $this->get(route(RouteNamesAdmin::LOGS));

        $response->assertOk();
        $response->assertViewIs('pages.admin.logs.index');

        $response->assertSee($logFile1);
        $response->assertSee($logFile2);
    }

    /** @test */
    public function it_displays_selected_log_file_content(): void
    {
        $logFile = 'selected_log.log';
        $logContent = "Some error message";

        File::put($this->logDir . '/' . $logFile, $logContent);

        $response = $this->get(route(RouteNamesAdmin::LOGS, ['log_file' => $logFile]));

        $response->assertOk();
        $response->assertViewIs('pages.admin.logs.index');
        $response->assertSee($logFile);
        $response->assertSee($logContent);
    }
}
