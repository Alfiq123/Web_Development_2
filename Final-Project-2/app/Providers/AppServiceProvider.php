<?php

namespace App\Providers;

use App\Models\Contact;
use App\Models\SiteProfile;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.public', function ($view): void {
            $view->with('site', once(fn (): ?SiteProfile => SiteProfile::query()->first()));
        });

        View::composer('layouts.admin', function ($view): void {
            $view->with('unreadContactsCount', once(
                fn (): int => Contact::query()->where('is_read', false)->count()
            ));
        });
    }
}
