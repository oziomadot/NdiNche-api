<?php

protected function redirectTo($request)
{
    if (! $request->expectsJson()) {
        // Check for staff guard
        if ($request->is('staff/*') || auth()->guard('staff')->check()) {
            return route('staff.login'); // Or your actual staff login route
        }

        return route('login'); // fallback
    }
}

