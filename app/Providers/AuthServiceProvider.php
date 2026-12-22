<?php

namespace App\Providers;

use App\Models\Ticket;
use App\Models\Word;
use App\Policies\V1\TicketPolicy;
use App\Policies\V1\WordPolicy;
// use Illuminate\Support\ServiceProvider;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Ticket::class => TicketPolicy::class,
        Word::class => WordPolicy::class,
    ];
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {        
        $this->registerPolicies();
    }
}
