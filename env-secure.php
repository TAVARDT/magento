<?php
/**
 * TAVARDT Elite Magento 2 Security Configuration Snippets
 * 
 * Instructions: These are array snippets intended to be merged carefully into 
 * your Magento `app/etc/env.php` file. DO NOT overwrite the entire file.
 */

return [
    // 1. Force Production Mode (Prevents errors and stack traces from leaking to users)
    'MAGE_MODE' => 'production',

    // 2. Performance: Redis Configuration for Sessions (Instead of files or database)
    'session' => [
        'save' => 'redis',
        'redis' => [
            'host' => '127.0.0.1',
            'port' => '6379',
            'password' => '',
            'timeout' => '2.5',
            'persistent_identifier' => '',
            'database' => '2', // Use a dedicated DB ID for sessions
            'compression_threshold' => '2048',
            'compression_library' => 'gzip',
            'log_level' => '1',
            'max_concurrency' => '6', // Tuning for high-traffic checkouts
            'break_after_frontend' => '5',
            'break_after_adminhtml' => '30',
            'first_lifetime' => '600',
            'bot_first_lifetime' => '60', // Crucial to prevent bots from exhausting RAM
            'bot_lifetime' => '7200',
            'disable_locking' => '0',
            'min_lifetime' => '60',
            'max_lifetime' => '2592000'
        ]
    ],

    // 3. Performance: Redis Configuration for Page Cache & Default Cache
    'cache' => [
        'frontend' => [
            'default' => [
                'id_prefix' => 'tavardt_magento_',
                'backend' => 'Cm_Cache_Backend_Redis',
                'backend_options' => [
                    'server' => '127.0.0.1',
                    'port' => '6379',
                    'database' => '0', // Use DB 0 for default cache
                    'password' => '',
                    'compress_data' => '1',
                    'compression_lib' => ''
                ]
            ],
            'page_cache' => [
                'id_prefix' => 'tavardt_magento_',
                'backend' => 'Cm_Cache_Backend_Redis',
                'backend_options' => [
                    'server' => '127.0.0.1',
                    'port' => '6379',
                    'database' => '1', // Use DB 1 for page cache
                    'password' => '',
                    'compress_data' => '0',
                    'compression_lib' => ''
                ]
            ]
        ]
    ],

    // 4. Protect custom admin path (Don't use 'admin')
    'backend' => [
        'frontName' => 'elite_admin_area_5948'
    ]
];
