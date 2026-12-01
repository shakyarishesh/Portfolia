<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [\App\Http\Middleware\SecurityHeaders::class]);
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
        // The admin's current portfolio must be set before {project}, {media}… are bound, so binding is scoped.
        $middleware->prependToPriorityList(\Illuminate\Routing\Middleware\SubstituteBindings::class, \App\Http\Middleware\ResolveAdminPortfolio::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(fn ($request) => $request->is('api/*') || $request->expectsJson());
        // 419 (stale CSRF token: session expired, tab restored from cache, logged out in another tab) → back to the form
        // with what was typed and a fresh token, instead of a dead "Page expired" screen.
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, \Illuminate\Http\Request $request) {
            if ($e->getStatusCode() !== 419 || $request->expectsJson()) {
                return null;
            }
            $to = url()->previous().($request->routeIs('contact.store') ? '#contact' : '');

            return redirect()->to($to)
                ->withInput($request->except('_token', 'password', 'password_confirmation', 'cv', 'file'))
                ->withErrors(['form' => 'Your session expired, so nothing was sent. Please submit the form again.']);
        });
    })->create();
