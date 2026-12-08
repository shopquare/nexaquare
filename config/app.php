<?php

declare(strict_types=1);

return [
    'name' => env_val('APP_NAME', 'NexaQuare'),
    'tagline' => env_val('APP_TAGLINE', 'Silent Partner. Smart Solutions.'),
    'env' => env_val('APP_ENV', 'production'),
    'debug' => filter_var(env_val('APP_DEBUG', false), FILTER_VALIDATE_BOOLEAN),
    'url' => rtrim((string) env_val('APP_URL', ''), '/'),
    'timezone' => env_val('APP_TIMEZONE', 'Asia/Kolkata'),
    'session' => [
        'name' => env_val('SESSION_NAME', 'nexaquare_sid'),
        'lifetime' => (int) env_val('SESSION_LIFETIME', 7200),
        'httponly' => true,
        'samesite' => 'Lax',
    ],
    'upload' => [
        'max_bytes' => (int) env_val('UPLOAD_MAX_BYTES', 5242880),
        'allowed_mimes' => ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
    ],
    'mail' => [
        'from_email' => env_val('MAIL_FROM', 'hey@nexaquare.com'),
        'from_name' => env_val('APP_NAME', 'NexaQuare'),
    ],
];
