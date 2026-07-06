<?php

namespace App\Providers;

use App\Application\Contact\Interfaces\ContactMailSenderInterface;
use App\Infrastructure\Mail\LaravelContactMailSender;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            ContactMailSenderInterface::class,
            LaravelContactMailSender::class,
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
