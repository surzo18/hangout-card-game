<?php

namespace Tests\Unit\Repositories;

use App\Models\TrackingVisit\TrackingVisit;
use App\Repositories\TrackingVisit\TrackingVisitRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class TrackingVisitRepositoryTest extends TestCase
{
    use RefreshDatabase;

    protected TrackingVisitRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        $this->repository = new TrackingVisitRepository(new TrackingVisit());
    }

    /** @test */
    public function it_detects_unique_ip_for_today(): void
    {
        $ip = '192.168.1.1';
        $this->assertTrue($this->repository->isUniqueForIpToday($ip));

        TrackingVisit::factory()->create([
            TrackingVisit::IP_ADDRESS => $ip,
            TrackingVisit::VISITED_AT => now(),
        ]);

        $this->assertFalse($this->repository->isUniqueForIpToday($ip));
    }

    /** @test */
    public function it_counts_total_and_unique_visits(): void
    {
        TrackingVisit::factory()->create([TrackingVisit::IS_UNIQUE => false]);
        TrackingVisit::factory()->create([TrackingVisit::IS_UNIQUE => true]);

        $this->assertEquals(2, $this->repository->getTotalVisits());
        $this->assertEquals(1, $this->repository->getUniqueVisits());
    }

    /** @test */
    public function it_returns_visits_grouped_by_source(): void
    {
        TrackingVisit::factory()->create([TrackingVisit::SOURCE => 'Facebook']);
        TrackingVisit::factory()->create([TrackingVisit::SOURCE => 'Facebook']);
        TrackingVisit::factory()->create([TrackingVisit::SOURCE => 'Google']);

        $results = $this->repository->getVisitsBySource();

        $this->assertEquals(['Facebook', 'Google'], $results->pluck('source')->all());
    }

    /** @test */
    public function it_returns_top_referrers(): void
    {
        TrackingVisit::factory()->count(3)->create([TrackingVisit::REFERER => 'https://fb.com']);
        TrackingVisit::factory()->count(2)->create([TrackingVisit::REFERER => 'https://google.com']);

        $results = $this->repository->getTopReferrers();

        $this->assertCount(2, $results);
        $this->assertEquals('https://fb.com', $results->first()->referer);
    }
}




