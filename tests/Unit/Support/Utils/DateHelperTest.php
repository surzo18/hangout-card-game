<?php

namespace Tests\Unit\Support\Utils;

use App\Support\Utils\DateUtil;
use Carbon\Carbon;
use Tests\TestCase;

/**
 * Class DateHelperTest
 *
 * Unit tests for the DateHelper utility class.
 *
 * @covers \App\Support\Utils\DateUtil
 */
class DateHelperTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Fix current time to a known date
        Carbon::setTestNow(Carbon::parse('2025-04-22'));
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        Carbon::setTestNow(); // Clear the test "now"
    }

    /**
     * Test that daysSince returns the correct number of full days.
     *
     * @return void
     */
    public function test_days_since_returns_correct_difference(): void
    {
        $date = Carbon::parse('2025-04-20');
        $this->assertEquals(2, DateUtil::daysSince($date));
    }

    /**
     * Test that isOlderThan returns true if the date is older than given days.
     *
     * @return void
     */
    public function test_is_older_than_returns_true(): void
    {
        $date = Carbon::parse('2025-04-01');
        $this->assertTrue(DateUtil::isOlderThan($date, 10));
    }

    /**
     * Test that isOlderThan returns false if the date is not older than given days.
     *
     * @return void
     */
    public function test_is_older_than_returns_false(): void
    {
        $date = Carbon::parse('2025-04-21');
        $this->assertFalse(DateUtil::isOlderThan($date, 2));
    }

    /**
     * Test that isToday returns true for today.
     *
     * @return void
     */
    public function test_is_today_returns_true(): void
    {
        $date = Carbon::parse('2025-04-22');
        $this->assertTrue(DateUtil::isToday($date));
    }

    /**
     * Test that isToday returns false for any non-today date.
     *
     * @return void
     */
    public function test_is_today_returns_false(): void
    {
        $date = Carbon::parse('2025-04-21');
        $this->assertFalse(DateUtil::isToday($date));
    }
}
