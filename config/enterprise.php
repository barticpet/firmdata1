<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Enterprise Configuration
    |--------------------------------------------------------------------------
    |
    | Configurări pentru modulul Enterprise care gestionează volume mari de firme
    |
    */

    // Paginare și limite
    'pagination' => [
        'default_per_page' => 25,
        'max_per_page' => 100,
        'max_page_number' => 2000, // Pentru performanță
    ],

    // Cache settings
    'cache' => [
        'dashboard_stats_ttl' => 3600, // 1 oră
        'advanced_stats_ttl' => 7200, // 2 ore
        'top_judete_ttl' => 3600, // 1 oră
        'quick_search_ttl' => 300, // 5 minute
    ],

    // Export limits
    'export' => [
        'max_records' => 50000,
        'chunk_size' => 1000,
        'allowed_formats' => ['csv', 'excel'],
        'timeout' => 300, // 5 minute
    ],

    // Batch operations
    'batch' => [
        'max_items' => 1000,
        'allowed_operations' => [
            'activate', 
            'deactivate', 
            'delete', 
            'update_judet'
        ],
    ],

    // Database optimization
    'database' => [
        'use_indexes' => true,
        'optimize_queries' => true,
        'connection' => 'external_mysql', // conexiunea pentru firme
    ],

    // Search configuration
    'search' => [
        'min_term_length' => 2,
        'max_term_length' => 50,
        'quick_search_limit' => 15,
        'timeout' => 10, // secunde
    ],

    // Performance settings
    'performance' => [
        'memory_limit' => '1G',
        'max_execution_time' => 300,
        'enable_query_cache' => true,
        'enable_opcache' => true,
    ],

    // Monitoring
    'monitoring' => [
        'log_slow_queries' => true,
        'slow_query_threshold' => 2000, // ms
        'enable_health_checks' => true,
        'alert_on_errors' => true,
    ],

    // UI Settings
    'ui' => [
        'items_per_page_options' => [25, 50, 100],
        'enable_bulk_actions' => true,
        'enable_export' => true,
        'enable_quick_search' => true,
    ],

    // Security
    'security' => [
        'require_auth' => true,
        'admin_only_batch' => true,
        'rate_limit' => [
            'api_calls_per_minute' => 60,
            'export_calls_per_hour' => 10,
        ],
    ],

    // File paths
    'paths' => [
        'temp_export' => storage_path('app/temp/exports'),
        'logs' => storage_path('logs/enterprise'),
    ],
];