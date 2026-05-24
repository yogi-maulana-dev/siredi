<?php

// Load Laravel and run migrations
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);

// Run migrations
$exitCode = $kernel->call('migrate');

echo "Migrations completed with exit code: $exitCode\n";

exit($exitCode);
?>
