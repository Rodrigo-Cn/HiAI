<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Auth;

if (! function_exists('user')) {
    function user(): ?User
    {
        if (Auth::check()) {
            return Auth::user();
        }

        return null;
    }
}
