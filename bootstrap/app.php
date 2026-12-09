<?php

use App\Http\Middleware\PastikanAkunAktif;
use App\Http\Middleware\PastikanRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Aplikasi diuji lewat terowongan Cloudflare yang menerima HTTPS lalu
        // meneruskannya ke server lokal sebagai HTTP. Tanpa mempercayai proxy,
        // setiap alamat yang dibangun Laravel memakai skema http dan diblokir
        // peramban sebagai mixed content. Nilai '*' hanya pantas selama
        // pengujian lewat terowongan; untuk produksi daftarnya harus dibatasi
        // pada alamat proxy yang sebenarnya.
        $middleware->trustProxies(at: '*');

        // SPA dan API berada pada domain yang sama, sehingga autentikasi
        // memakai cookie sesi, bukan token di localStorage. statefulApi()
        // memasang middleware sesi dan verifikasi CSRF untuk permintaan yang
        // datang dari domain pada SANCTUM_STATEFUL_DOMAINS.
        $middleware->statefulApi();

        $middleware->alias([
            'role' => PastikanRole::class,
            'akun.aktif' => PastikanAkunAktif::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
