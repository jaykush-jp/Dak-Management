<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Log;

class LogSuccessfulLogin
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Login $event)
    {
        $request = request();
        $ip = $request->ip();

        // Location API
        $location = @json_decode(file_get_contents("http://ip-api.com/json/{$ip}"));

        Log::channel('audit')->info('USER_LOGIN', [
            'user_id' => $event->user->id,
            'email' => $event->user->email,
            'ip' => $ip,
            'city' => $location->city ?? 'N/A',
            'country' => $location->country ?? 'N/A',
            'port' => $request->getPort(),
            'browser' => $request->userAgent(),
            'time' => now(),
        ]);
    }
}
