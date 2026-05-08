<?php

namespace App\Providers;

use App\Contracts\Interfaces\BaseInterface;
use App\Contracts\Interfaces\Product\ProductInterface;
use App\Contracts\Interfaces\User\XUserInterface;
use App\Contracts\Repositories\BaseRepository;
use App\Contracts\Repositories\Product\ProductRepository;
use App\Contracts\Repositories\User\XUserRepository;
use Illuminate\Support\ServiceProvider;
use App\Contracts\Interfaces\User\UserInterface;
use App\Contracts\Repositories\User\UserRepository;

class AppServiceProvider extends ServiceProvider
{
    public array $bindings = [
        BaseInterface::class => BaseRepository::class,
        UserInterface::class => UserRepository::class,
        ProductInterface::class => ProductRepository::class,
        XUserInterface::class => XUserRepository::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        foreach ($this->bindings as $interface => $implementation) {
            $this->app->bind($interface, $implementation);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
