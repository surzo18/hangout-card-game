<?php

namespace App\Console\Commands;

use App\Services\Order\OrderService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CancelStaleOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:cancel-stale';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cancel all orders with CREATED status older than 1 hour';

    /**
     * Create a new command instance.
     *
     * @param OrderService $orderService The service handling order business logic.
     */
    public function __construct(protected OrderService $orderService)
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $threshold = now()->subHour();
        // Todo: Schedule command
        // Todo: test + fix missing
        $cancelledCount = $this->orderService->cancelStaleOrders($threshold);

        Log::info('Cancelled stale orders', ['count' => $cancelledCount]);
        $this->info("Cancelled {$cancelledCount} stale orders.");

        return 0;
    }
}
