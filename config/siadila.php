<?php

return [
    'production' => [
        'disk_critical_percentage' => (float) env('SIADILA_DISK_CRITICAL_PERCENTAGE', 85),
        'memory_critical_percentage' => (float) env('SIADILA_MEMORY_CRITICAL_PERCENTAGE', 85),
        'health_cache_seconds' => (int) env('SIADILA_HEALTH_CACHE_SECONDS', 60),
        'private_storage_disk' => env('SIADILA_PRIVATE_STORAGE_DISK', 'local'),
    ],
];
