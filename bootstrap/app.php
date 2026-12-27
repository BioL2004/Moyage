<?php

use App\Http\Middleware\OptionalSanctum;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Rate Limiting für alle Routen in routes/api.php aktivieren
        // (Standard: 60 Requests/Minute, konfigurierbar in RouteServiceProvider
        // bzw. per Limiter in AppServiceProvider::boot())
        $middleware->throttleApi();

        // Middleware-Alias für optionale Sanctum-Authentifizierung
        // (z. B. für /markers/data: öffentlich erreichbar, erkennt aber
        // eingeloggte User, um zusätzlich deren private Marker auszuliefern)
        $middleware->alias([
            'optional.sanctum' => OptionalSanctum::class,
        ]);

        // Hinweis: routes/api.php läuft über die "api"-Middleware-Gruppe,
        // die standardmäßig KEINE VerifyCsrfToken-Middleware enthält.
        // CSRF-Ausnahmen sind daher für die API nicht nötig.
        // Falls du künftig einen Webhook o.ä. im web.php-Stack brauchst,
        // der ausgenommen werden muss, hier mit echtem PFAD (nicht Routenname):
        //
        // $middleware->validateCsrfTokens(except: [
        //     'webhooks/stripe',
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
