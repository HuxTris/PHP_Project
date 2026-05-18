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
        // Nếu muốn gán middleware này cho tất cả các trang web:
        // $middleware->append(App\Http\Middleware\CheckOld::class);
        
        // Hoặc nếu muốn tạo tên viết tắt để gọi trong file web.php:
        $middleware->alias(['checkold' => App\Http\Middleware\CheckOld::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
