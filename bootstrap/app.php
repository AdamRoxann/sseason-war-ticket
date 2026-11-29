<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', api: __DIR__.'/../routes/api.php', commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php', health: '/up')
    ->withBroadcasting(__DIR__.'/../routes/channels.php', ['middleware' => ['web', 'auth']])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['admin' => \App\Http\Middleware\EnsureUserIsAdmin::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // 413 / file too large — redirect back with a friendly message
        $exceptions->render(function (PostTooLargeException $e, $request) {
            return back()->withErrors(['proof' => 'Your file is too large. Please upload a file smaller than 25 MB.']);
        });

        // Generic HTTP errors (403, 404, 500…) — show a friendly page instead of a blank error
        $exceptions->render(function (HttpException $e, $request) {
            if ($request->expectsJson()) {
                return null; // Let the default JSON handler deal with API errors
            }
            $status = $e->getStatusCode();
            $messages = [
                403 => ['Access denied.', 'You do not have permission to view this page.'],
                404 => ['Page not found.', 'The page you are looking for does not exist or has been moved.'],
                419 => ['Session expired.', 'Your session has expired. Please refresh the page and try again.'],
                429 => ['Too many requests.', 'You are doing that too fast. Please wait a moment and try again.'],
                500 => ['Something went wrong.', 'An unexpected error occurred on our end. Please try again later.'],
            ];
            [$title, $description] = $messages[$status] ?? ["Error {$status}", 'Something went wrong. Please try again.'];
            return response()->view('errors.generic', compact('status', 'title', 'description'), $status);
        });
    })
    ->create();
