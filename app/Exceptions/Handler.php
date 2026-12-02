<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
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

        $this->renderable(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, $request) {
            if ($e->getStatusCode() === 419) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Sesi halaman telah kedaluwarsa, silakan muat ulang halaman.'], 419);
                }

                if ($request->is('login') || $request->is('register') || $request->is('admin/register')) {
                    return redirect($request->url())
                        ->withInput($request->except('password', 'password_confirmation'))
                        ->with('error', 'Sesi halaman telah diperbarui. Silakan coba masuk kembali.');
                }

                return redirect()->back()
                    ->withInput($request->except('password', 'password_confirmation'))
                    ->with('error', 'Sesi halaman telah kedaluwarsa. Silakan ulangi kembali.');
            }
        });
    }
}
