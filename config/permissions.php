<?php

declare(strict_types=1);

return [
    'super_admin' => ['*'],
    'admin' => [
        'dashboard.view',
        'pages.manage',
        'services.manage',
        'products.manage',
        'blogs.manage',
        'leads.manage',
        'users.manage',
        'settings.manage',
        'modules.manage',
        'reports.view',
    ],
    'editor' => [
        'dashboard.view',
        'pages.manage',
        'services.manage',
        'blogs.manage',
    ],
    'customer' => [
        'cabinet.view',
        'quotes.create',
    ],
];
