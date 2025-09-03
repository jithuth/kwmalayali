<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        // You can define reportable or renderable logic here
    }

    /**
     * Handle unauthenticated user redirection.
     */
    public function unauthenticated($request, AuthenticationException $exception)
    {
        // If it's an API request, return JSON response
        if ($request->expectsJson()) {
            return response()->json(['message' => $exception->getMessage()], 401);
        }

        // Redirect admin users to /admin/login
        if ($request->is('admin') || $request->is('admin/*')) {
            return redirect('/admin/login');
        }

        // Default fallback
        return redirect(route('login'));
    }
}
