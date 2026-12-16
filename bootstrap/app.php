<?php

use App\Console\Commands\PurgeOrphanStudentDocuments;
use App\Http\Middleware\EnsureAccountNotBanned;
use App\Http\Middleware\EnsureEmployerApproved;
use App\Http\Middleware\EnsureStudentProfileComplete;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            'student.profile.complete' => EnsureStudentProfileComplete::class,
            'employer.approved' => EnsureEmployerApproved::class,
        ]);
        $middleware->web(append: [
            EnsureAccountNotBanned::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })
    ->withSchedule(function (Schedule $schedule): void {
        $schedule->command(PurgeOrphanStudentDocuments::class)->daily();
    })
    ->create();
