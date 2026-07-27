<?php

return [
    'cdn_url' => env('CDN_URL'),
    'media_disk' => env('FILESYSTEM_DISK', 'public'),
    'cache_ttl' => 300,
    'locales' => ['tr', 'en'],
    'security' => ['csrf' => true, 'rate_limit' => 'forum', 'captcha' => true, 'audit_log' => true],
];
