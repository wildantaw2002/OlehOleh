<?php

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
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->reportable(function (\Illuminate\Http\Exceptions\PostTooLargeException $e) {
            // Tidak perlu report ke log karena ini expected error
            return false;
        });

        $exceptions->renderable(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Ukuran file terlalu besar. Maksimal 2MB.'], 413);
            }
            
            return redirect()->back()->withInput()->withErrors([
                'foto' => 'Ukuran foto terlalu besar. Maksimal 2MB.'
            ]);
        });
    })->create();
