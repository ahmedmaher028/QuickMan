<?php

use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\EnsureRider;
use App\Http\Middleware\EnsureStoreOwner;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\ResolveStore;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('admin', 'admin/*')
            ? route('admin.login')
            : route('login'));

        $middleware->web(append: [
            SecurityHeaders::class,
            EnsureAccountIsActive::class,
            ResolveStore::class,
            SetLocale::class,
        ]);

        $middleware->api(append: [
            ResolveStore::class,
        ]);

        $middleware->appendToPriorityList(StartSession::class, ResolveStore::class);
        $middleware->appendToPriorityList(StartSession::class, SetLocale::class);
        $middleware->prependToPriorityList(SubstituteBindings::class, EnsureStoreOwner::class);
        $middleware->prependToPriorityList(SubstituteBindings::class, EnsureRider::class);

        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'active.account' => EnsureAccountIsActive::class,
            'store.owner' => EnsureStoreOwner::class,
            'rider' => EnsureRider::class,
            'verified' => EnsureEmailIsVerified::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
