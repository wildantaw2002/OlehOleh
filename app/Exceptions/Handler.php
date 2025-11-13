<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $e)
    {
        // Handle large POST payload (php's post_max_size) early and convert to a friendly validation error
        if ($e instanceof PostTooLargeException) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Ukuran data POST terlalu besar. Periksa ukuran file.'], 413);
            }

            // Redirect back with old input and a validation-like error for 'foto'
            return redirect()->back()->withInput()->withErrors([
                'foto' => 'Ukuran foto terlalu besar. Periksa ukuran file (post_max_size).'
            ]);
        }

        return parent::render($request, $e);
    }
}
