<?php

namespace Tests\Unit\Support\Utils;

use App\Support\Enums\ToastType;
use App\Support\Utils\Toast;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

/**
 * Class ToastTest
 *
 * Unit tests for the Toast utility class, ensuring toast creation,
 * serialization, and session storage behave as expected.
 *
 * @covers \App\Support\Utils\Toast
 */
class ToastTest extends TestCase
{
    /**
     * Test creating a success toast using the factory method.
     *
     * @return void
     */
    public function test_can_create_success_toast(): void
    {
        $toast = Toast::success('Saved!');

        $this->assertEquals('Saved!', $toast->getMessage());
        $this->assertEquals(ToastType::SUCCESS, $toast->getType());
        $this->assertEquals('fas fa-check-circle', $toast->getIcon());
    }

    /**
     * Test creating an error toast using the factory method.
     *
     * @return void
     */
    public function test_can_create_error_toast(): void
    {
        $toast = Toast::error('Failed');

        $this->assertEquals(ToastType::ERROR, $toast->getType());
        $this->assertEquals('fas fa-exclamation-circle', $toast->getIcon());
    }

    /**
     * Test JSON serialization of a toast object.
     *
     * @return void
     */
    public function test_toast_can_be_serialized_to_json(): void
    {
        $toast = Toast::info('Note', 'custom-icon');

        $this->assertEquals([
            'message' => 'Note',
            'type' => 'info',
            'icon' => 'custom-icon',
        ], $toast->jsonSerialize());
    }

    /**
     * Test that a toast is properly added to the session flash data.
     *
     * @return void
     */
    public function test_toast_is_stored_in_session(): void
    {
        Session::start();

        $toast = Toast::warning('Warning!');
        Toast::addToastToSession($toast);

        $flashed = Session::get(Toast::TOAST_SESSION_KEY);

        $this->assertIsArray($flashed);
        $this->assertCount(1, $flashed);
        $this->assertInstanceOf(Toast::class, $flashed[0]);
        $this->assertEquals('Warning!', $flashed[0]->getMessage());
    }
}
