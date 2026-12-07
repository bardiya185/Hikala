<?php

require __DIR__.'/../app/Support/helpers.php';

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function ($middleware) {

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            'optional.auth' => \App\Http\Middleware\OptionalAuth::class,
        ]);

        $middleware->api(prepend: [
            \Illuminate\Routing\Middleware\ThrottleRequests::class.':api',
        ]);

        // مهمان‌ها را به JSON 401 هدایت کن، نه به route «login» که وجود ندارد
        $middleware->redirectGuestsTo(fn () => null);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // همه خطاهای API به‌صورت فارسی به فرانت برمی‌گردند
        $exceptions->render(function (\Throwable $e, $request) {
            if (!$request->is('api/*') && !$request->expectsJson()) {
                return null;
            }

            // خطاهای اعتبارسنجی (اگر پاسخ سفارشی از قبل تنظیم نشده باشد)
            if ($e instanceof \Illuminate\Validation\ValidationException) {
                if ($e->response) {
                    return null;
                }
                return response()->json([
                    'success' => false,
                    'message' => 'خطاهای اعتبارسنجی',
                    'errors' => $e->errors(),
                ], 422);
            }

            // احراز هویت نشده
            if ($e instanceof \Illuminate\Auth\AuthenticationException) {
                return response()->json([
                    'success' => false,
                    'message' => 'احراز هویت نشده است.',
                ], 401);
            }

            // دسترسی غیرمجاز
            if ($e instanceof \Illuminate\Auth\Access\AuthorizationException) {
                return response()->json([
                    'success' => false,
                    'message' => 'شما مجاز به انجام این عمل نیستید.',
                ], 403);
            }

            // مدل یافت نشد
            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                return response()->json([
                    'success' => false,
                    'message' => 'مورد درخواستی یافت نشد.',
                ], 404);
            }

            // محدودیت نرخ درخواست
            if ($e instanceof \Illuminate\Http\Exceptions\ThrottleRequestsException) {
                return response()->json([
                    'success' => false,
                    'message' => 'درخواست‌های زیادی ارسال شده است. لطفاً کمی صبر کنید.',
                ], 429);
            }

            // خطاهای HTTP (abort)
            if ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface) {
                $status = $e->getStatusCode();
                $message = $e->getMessage();
                $defaults = [
                    400 => 'درخواست نامعتبر است.',
                    401 => 'احراز هویت نشده است.',
                    403 => 'شما مجاز به انجام این عمل نیستید.',
                    404 => 'مورد درخواستی یافت نشد.',
                    405 => 'روش درخواست مجاز نیست.',
                    422 => 'خطاهای اعتبارسنجی',
                    429 => 'درخواست‌های زیادی ارسال شده است. لطفاً کمی صبر کنید.',
                    500 => 'خطای سرور رخ داده است.',
                ];
                return response()->json([
                    'success' => false,
                    'message' => $message ?: ($defaults[$status] ?? 'خطای سرور رخ داده است.'),
                ], $status);
            }

            // خطای داخلی سرور
            return response()->json([
                'success' => false,
                'message' => 'خطای سرور رخ داده است. لطفاً بعداً تلاش کنید.',
            ], 500);
        });
    })->create();
