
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
    ->withMiddleware(function (Middleware $middleware) {
        // إضافة CORS middleware
        $middleware->append(\Illuminate\Http\Middleware\HandleCors::class);

        // تسجيل الـ middleware بأسماء مستعارة
        $middleware->alias([
            'client' => \App\Http\Middleware\IsClient::class,
            'support' => \App\Http\Middleware\IsSupport::class,
            'client_or_support' => \App\Http\Middleware\IsClientOrSupport::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
