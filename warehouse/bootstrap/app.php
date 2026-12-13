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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');
        $middleware->redirectGuestsTo(fn () => \App\Services\TsthUrl::pengunjung('/login'));

        $middleware->encryptCookies(except: [
            \App\Http\Middleware\CrossPortAuthMiddleware::COOKIE_NAME,
        ]);

        $middleware->priority([
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \App\Http\Middleware\CrossPortAuthMiddleware::class,
            \Illuminate\Auth\Middleware\Authenticate::class,
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
            \App\Http\Middleware\CrossPortAuthMiddleware::class,
            \App\Http\Middleware\CheckUserStatusAndForceLogout::class,
        ]);

        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $handle419 = function (\Illuminate\Http\Request $request) {
            if ($request->is('logout') || $request->is('admin/logout')) {
                if (\Illuminate\Support\Facades\Auth::check()) {
                    \Illuminate\Support\Facades\Auth::guard('web')->logout();
                }
                $request->session()->forget('auth_last_activity_at');
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                \App\Http\Middleware\CrossPortAuthMiddleware::forgetAllCookies($request);

                return redirect()->route('login')->with('info', 'Sesi telah berakhir dan Anda telah keluar.');
            }

            return back()->with('error', 'Halaman kadaluarsa (CSRF/sesi berubah). Silakan ulangi kembali.');
        };

        $exceptions->render(fn (\Illuminate\Session\TokenMismatchException $e, \Illuminate\Http\Request $request) => $handle419($request));
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e, \Illuminate\Http\Request $request) use ($handle419) {
            if ($e->getStatusCode() === 419) {
                return $handle419($request);
            }
            return null;
        });
    })->create();
