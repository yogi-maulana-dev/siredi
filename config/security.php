<?php

/**
 * SIREDI - Sistem Informasi Repositori Digital
 * Universitas Muhammadiyah Lampung
 * 
 * Security Configuration - Konfigurasi keamanan enterprise-grade
 */

return [
    /*
    |--------------------------------------------------------------------------
    | Rate Limiting Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi rate limiting untuk berbagai endpoints untuk mencegah
    | brute force attacks dan abuse
    |
    */

    'rate_limits' => [
        'login' => env('RATE_LIMIT_LOGIN', '5,1'),        // 5 attempts per 1 minute
        'download' => env('RATE_LIMIT_DOWNLOAD', '60,1'), // 60 downloads per 1 minute
        'api' => env('RATE_LIMIT_API', '60,1'),          // 60 requests per 1 minute
        'search' => env('RATE_LIMIT_SEARCH', '100,1'),   // 100 searches per 1 minute
    ],

    /*
    |--------------------------------------------------------------------------
    | File Upload Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi validasi file upload dengan ketat
    |
    */

    'file_upload' => [
        'max_size' => env('FILE_UPLOAD_MAX_SIZE', 52428800), // 50MB in bytes
        'path' => env('FILE_UPLOAD_PATH', 'documents'),
        'allowed_extensions' => explode(',', env('ALLOWED_FILE_TYPES', 'pdf,epub')),
        'allowed_mime_types' => explode(',', env('ALLOWED_MIME_TYPES', 'application/pdf,application/epub+zip')),
        'scan_for_malware' => env('SCAN_FOR_MALWARE', false), // Require ClamAV
    ],

    /*
    |--------------------------------------------------------------------------
    | Storage Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk private storage files
    |
    */

    'storage' => [
        'disk' => 'private',              // Gunakan private disk, bukan public
        'visibility' => 'private',         // Tetap private
        'permissions' => [
            'file' => 0644,               // File permissions
            'dir' => 0755,                // Directory permissions
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Security
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk keamanan authentication
    |
    */

    'auth' => [
        'two_factor_enabled' => env('TWO_FACTOR_ENABLED', true),
        'two_factor_provider' => env('TWO_FACTOR_SMS_PROVIDER', 'nexmo'), // nexmo or twillio
        'session_timeout' => 120, // Session timeout in minutes
        'password_reset_timeout' => 60, // Password reset link timeout in minutes
        'require_email_verification' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Headers Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi security headers untuk mencegah berbagai attacks
    |
    */

    'security_headers' => [
        'enabled' => env('SECURITY_HEADERS_ENABLED', true),
        'csp_enabled' => env('CSP_ENABLED', true),
        'hsts_enabled' => env('HSTS_ENABLED', true),
        'hsts_max_age' => 31536000, // 1 year in seconds
        'frame_options' => 'DENY',
        'content_type_options' => 'nosniff',
        'xss_protection' => '1; mode=block',
    ],

    /*
    |--------------------------------------------------------------------------
    | Audit & Logging Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk audit trail dan logging
    |
    */

    'audit' => [
        'log_enabled' => env('AUDIT_LOG_ENABLED', true),
        'log_actions' => [
            'download' => true,
            'view' => true,
            'upload' => true,
            'delete' => true,
            'user_login' => true,
            'admin_action' => true,
        ],
        'retention_days' => 90, // Berapa lama menyimpan logs (dalam hari)
    ],

    /*
    |--------------------------------------------------------------------------
    | Database Security
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk keamanan database
    |
    */

    'database' => [
        'encrypt_sensitive_data' => true,
        'log_queries' => env('DB_QUERY_LOG', false), // Set true untuk debugging
    ],

    /*
    |--------------------------------------------------------------------------
    | File Integrity Checking
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk file integrity checking menggunakan hash
    |
    */

    'file_integrity' => [
        'algorithm' => 'sha256', // sha256, sha512
        'verify_on_download' => true,
        'verify_on_upload' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | CORS Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi CORS untuk API access
    |
    */

    'cors' => [
        'allowed_origins' => explode(',', env('CORS_ALLOWED_ORIGINS', 'http://localhost:3000')),
        'allowed_methods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
        'allowed_headers' => ['*'],
        'max_age' => 3600,
    ],

    /*
    |--------------------------------------------------------------------------
    | Monitoring & Reporting
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk monitoring dan error reporting
    |
    */

    'monitoring' => [
        'enabled' => env('APP_MONITORING_ENABLED', false),
        'sentry_dsn' => env('SENTRY_LARAVEL_DSN', null),
        'slack_webhook' => env('SLACK_WEBHOOK_URL', null), // Alert kritis ke Slack
    ],
];
