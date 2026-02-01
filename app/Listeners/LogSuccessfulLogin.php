<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Log;

class LogSuccessfulLogin
{
    public function handle(Login $event): void
    {
        Log::info('Login exitoso', [
            'user_id' => $event->user->id,
            'ip' => request()->ip(),
        ]);
    }
}
