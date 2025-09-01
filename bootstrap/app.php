<?php

use App\Exceptions\ValidationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens([
            'input/hello',
            'input/hello/first',
            'input/hello/input',
            'input/hello/array',
            'input/type',
            'input/filter/only',
            'input/filter/except',
            'input/file/upload',
            'response/hello',
            '/response/type/view',
            '/response/type/json',
            '/response/type/file',
            '/response/type/download',
            '/cookie/set',
            '/cookie/get',
            '/cookie/clear',
            '/redirect/from',
            '/redirect/to',
            '/redirect/name',
            '/redirect/hello',
            '/redirect/action',
            '/redirect/away'
        ]);
        $middleware->alias([
            'contoh' => \App\Http\Middleware\ContohMiddleware::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontReport([
            \Illuminate\Validation\ValidationException::class
        ]);
        $exceptions->reportable(function (Throwable $e) {
            var_dump($e);
            return false;
        });
        $exceptions->renderable(function (ValidationException $e, Request $request) {
            return response("Bad Request", 400);
        });
    })->create();
