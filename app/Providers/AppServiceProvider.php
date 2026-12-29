<?php

namespace App\Providers;

use App\Repositories\Order\IOrderRepository;
use App\Services\Log\LogService;
use App\Services\Menu\MenuService;
use App\Support\Filesystem\Rulebook\IRulebookFileLocator;
use App\Support\Filesystem\Rulebook\RulebookFileLocator;
use Illuminate\Events\Dispatcher;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use JeroenNoten\LaravelAdminLte\Events\BuildingMenu;

/**
 * Class AppServiceProvider
 *
 * Registers and configures application-wide services, bindings, and bootstraps.
 *
 * @package App\Providers
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any container bindings or service providers.
     *
     * @return void
     */
    public function register(): void
    {
        // Register all repository and service layer bindings
        $this->app->register(RepositoryServiceProvider::class);
        $this->app->register(ServiceServiceProvider::class);

        $this->app->singleton(IRulebookFileLocator::class, fn () => new RulebookFileLocator(
            config('files.rulebook_directory'),
            config('files.rulebook_default_filename'),
        ));

        // Bind MenuService as a singleton, injecting its dependencies
        $this->app->singleton(MenuService::class, function ($app): MenuService {
            return new MenuService(
                $app->make(IOrderRepository::class),
                $app->make(LogService::class)
            );
        });
    }

    /**
     * Perform post-registration bootstrapping (e.g. listeners, UI config).
     *
     * @param Dispatcher  $events      Laravel event dispatcher.
     * @param MenuService $menuService Sidebar menu manager.
     * @return void
     */
    public function boot(Dispatcher $events, MenuService $menuService): void
    {
        $this->shareLayoutDefaults();

        // Use Bootstrap pagination views
        Paginator::useBootstrap();

        // Bind AdminLTE sidebar rendering logic
        $this->bootSidebarMenu($events, $menuService);
    }

    /**
     * Register sidebar items for AdminLTE layout during menu building.
     *
     * @param Dispatcher  $events
     * @param MenuService $menuService
     * @return void
     */
    protected function bootSidebarMenu(Dispatcher $events, MenuService $menuService): void
    {
        $events->listen(BuildingMenu::class, function (BuildingMenu $event) use ($menuService) {
            foreach ($menuService->getSidebarItems() as $item) {
                $event->menu->add($item);
            }
        });
    }

    /**
     * Share default layout-related variables with all views.
     *
     * These values are pulled from the `config/layout.php` configuration file and
     * injected into every view automatically. They can be overridden in individual views
     * by explicitly setting a local variable before rendering.
     *
     * @return void
     */
    protected function shareLayoutDefaults(): void
    {
        View::composer('*', function ($view) {
            $view->with([
                'activeTheme'      => config('layout.active_theme'),
            ]);
        });
    }
}
