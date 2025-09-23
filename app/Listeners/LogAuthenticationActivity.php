<?php

namespace App\Listeners;

use App\Services\ActivityLogger;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class LogAuthenticationActivity
{
    /**
     * Handle user login events.
     */
    public function handleLogin(Login $event): void
    {
        Log::info('Login event triggered for user: ' . $event->user->email);
        ActivityLogger::logLogin($event->user);
    }

    /**
     * Handle user logout events.
     */
    public function handleLogout(Logout $event): void
    {
        Log::info('Logout event triggered for user: ' . $event->user->email);
        ActivityLogger::logLogout($event->user);
    }

    /**
     * Register the listeners for the subscriber.
     */
    public function subscribe($events): void
    {
        $events->listen(
            Login::class,
            [LogAuthenticationActivity::class, 'handleLogin']
        );

        $events->listen(
            Logout::class,
            [LogAuthenticationActivity::class, 'handleLogout']
        );
    }
}
