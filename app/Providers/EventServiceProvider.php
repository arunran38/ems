<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Events\SubmitAddEmployeeForm;
use App\Listeners\AddEmployeeFormSubmitted;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        SubmitAddEmployeeForm::class => [
            AddEmployeeFormSubmitted::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }
}
