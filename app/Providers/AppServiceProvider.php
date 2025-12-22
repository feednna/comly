<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Глобальный контент для всех страниц
        Inertia::share([
            'cardCaseData' => [
                [
                    'title' => 'ДомДоктор',
                    'url' => '/case-detail',
                    'img' => 'case1.jpg',
                    'tag' => 'Техподдержка'
                ],
                [
                    'title' => 'MedSchedule',
                    'url' => '/case-detail',
                    'img' => 'case2.jpg',
                    'tag' => 'Техподдержка'
                ],
                [
                    'title' => 'FinHub',
                    'url' => '/case-detail',
                    'img' => 'case3.jpg',
                    'tag' => 'Техподдержка'
                ],
                [
                    'title' => 'AutoHouse',
                    'url' => '/case-detail',
                    'img' => 'case4.jpg',
                    'tag' => 'Техподдержка'
                ],
                [
                    'title' => 'GameCenter',
                    'url' => '/case-detail',
                    'img' => 'case5.jpg',
                    'tag' => 'Техподдержка'
                ],
                [
                    'title' => 'ДомДоктор',
                    'url' => '/case-detail',
                    'img' => 'case1.jpg',
                    'tag' => 'Техподдержка'
                ],
                [
                    'title' => 'MedSchedule',
                    'url' => '/case-detail',
                    'img' => 'case2.jpg',
                    'tag' => 'Техподдержка'
                ],
                [
                    'title' => 'FinHub',
                    'url' => '/case-detail',
                    'img' => 'case3.jpg',
                    'tag' => 'Техподдержка'
                ],
                [
                    'title' => 'AutoHouse',
                    'url' => '/case-detail',
                    'img' => 'case4.jpg',
                    'tag' => 'Техподдержка'
                ],
                [
                    'title' => 'GameCenter',
                    'url' => '/case-detail',
                    'img' => 'case5.jpg',
                    'tag' => 'Техподдержка'
                ],
            ],
        ]);
    }
}
