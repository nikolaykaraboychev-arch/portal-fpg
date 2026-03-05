<?php

use App\Console\Commands\ImportErpClients;
use App\Console\Commands\ImportErpConsultants;
use App\Console\Commands\ImportErpDeals;
use App\Console\Commands\ImportErpProducts;
use App\Console\Commands\ImportErpPayments;
use App\Console\Commands\ImportErpDocuments;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\TrustProxies;

return Application::configure(basePath: dirname(__DIR__))
    ->withCommands([
        ImportErpClients::class,
        ImportErpConsultants::class,
        ImportErpProducts::class,
        \App\Console\Commands\ImportErpDeals::class,
        \App\Console\Commands\ImportErpPayments::class,
        \App\Console\Commands\ImportErpDocuments::class,
    ])
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: [
            '192.168.0.0/16',
            '10.0.0.0/8',
            '172.16.0.0/12',
            '127.0.0.1',
            'cloudflare',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
