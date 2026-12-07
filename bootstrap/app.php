<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up'
    )
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
        ]);

        // No server-rendered "login" page/route exists (login is a modal
        // on the homepage), so send unauthenticated visitors to "/" instead
        // of letting the default Authenticate middleware call route('login')
        // — which doesn't exist and would throw a 500 error. The ?login=1
        // flag tells the homepage script to open the login modal right
        // away (e.g. after a guest is bounced back from /checkout).
        $middleware->redirectGuestsTo(fn ($request) => ($request->is('admin') || $request->is('admin/*')) ? '/admin/login' : '/?login=1');

        $middleware->validateCsrfTokens(
            except: [
                'auth/*',
                'api/*',
                'admin/*',
            ]
        );

    })
    ->withExceptions(function (Exceptions $exceptions) {})
    ->create();
