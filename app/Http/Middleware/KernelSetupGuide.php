<?php
/**
 * BRIGHTCORE – Kernel.php Configuration Guide
 *
 * Laravel 10+ এ নিচের পরিবর্তনগুলো করুন:
 *
 * 1. app/Http/Kernel.php খুলুন
 *
 * 2. $middlewareGroups['web'] array-এ যোগ করুন:
 *    \App\Http\Middleware\SetLocale::class,
 *
 * 3. $routeMiddleware (বা $middlewareAliases) array-এ যোগ করুন:
 *    'auth.admin' => \App\Http\Middleware\AdminAuth::class,
 *
 *
 * Laravel 11+ (bootstrap/app.php) এ:
 *
 * ->withMiddleware(function (Middleware $middleware) {
 *     $middleware->web(append: [
 *         \App\Http\Middleware\SetLocale::class,
 *     ]);
 *     $middleware->alias([
 *         'auth.admin' => \App\Http\Middleware\AdminAuth::class,
 *     ]);
 * })
 */
