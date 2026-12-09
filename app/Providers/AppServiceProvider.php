<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Тек әскери психолог (admin) нәтижелерді көре алады
        Gate::define('admin', fn (User $user) => $user->role === 'admin');

        Paginator::useBootstrapFive();

        // Интерфейс және валидация хабарламалары қазақ тілінде
        app()->setLocale('kk');
    }
}
