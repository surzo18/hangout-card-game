<?php

namespace App\Providers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class CommandServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot(): void
    {

    }

    /**
     * Call a console command.
     *
     * @param string $command
     * @return void
     */
    protected function callCommand(string $command): void
    {
        try {
            Artisan::call($command);
            $output = Artisan::output();
            Log::info("Command '{$command}' output: " . $output);
        } catch (\Exception $e) {
            Log::error("Failed to run command '{$command}': " . $e->getMessage(), ['exception' => $e]);
        }
    }
}
