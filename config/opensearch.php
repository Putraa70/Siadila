<?php

return [
    'host' => env('OPENSEARCH_HOST', env('OPENSEARCH_URL', 'http://localhost:9200')),
    'username' => env('OPENSEARCH_USERNAME'),
    'password' => env('OPENSEARCH_PASSWORD'),
    'index' => env('OPENSEARCH_INDEX', 'siadila_arsips'),
    'timeout' => (int) env('OPENSEARCH_TIMEOUT', 5),
    'enabled' => (bool) env('OPENSEARCH_ENABLED', true),
];
