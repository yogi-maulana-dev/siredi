<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array<int, class-string|string>
     */
    protected $middleware = [
        // 🔐 FILE INTEGRITY MONITORING - SECURITY
        // Verify protected files haven't been modified
        \App\Http\Middleware\MonitorFileIntegrity::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array<string, array<int, class-string|string>>
     */
    protected $middlewareGroups = [
        'web' => [
            //
        ],

        'api' => [
            //
        ],
    ];

    /**
     * The application's middleware aliases.
     *
     * Aliases may be used to conveniently reference middleware classes
     * in routes and controllers.
     *
     * @var array<string, class-string|string>
     */
    protected $middlewareAliases = [
        //
    ];
}

