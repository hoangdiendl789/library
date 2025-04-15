<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Borrow_requests;
use App\Models\Categories;
use App\Models\Contact;
use App\Models\Slide;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        $loader = \Illuminate\Foundation\AliasLoader::getInstance();
        $loader->alias('Debugbar', \Barryvdh\Debugbar\Facades\Debugbar::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $quantityEmail = Contact::where('status', 0)->get();
        view()->share('quantityEmail', $quantityEmail);
        $categories = Categories::all();
        view()->share('categories', $categories);
        $slides = Slide::all();
        view()->share('slides', $slides);
    }
}
