<?php
/**
 * Production Configuration for Backup Management System
 * 
 * This file contains production-specific settings and optimizations
 * for the backup management system.
 */

return [
    /*
    |--------------------------------------------------------------------------
    | Backup Configuration
    |--------------------------------------------------------------------------
    */
    'backup' => [
        // Maximum file size for backups (in MB)
        'max_file_size' => env('BACKUP_MAX_SIZE_MB', 1000),
        
        // Retention period in days
        'retention_days' => env('BACKUP_RETENTION_DAYS', 30),
        
        // Compression enabled
        'compression' => env('BACKUP_COMPRESSION', true),
        
        // Backup directory
        'directory' => storage_path('app/backups'),
        
        // Allowed file extensions
        'allowed_extensions' => ['sql', 'gz'],
        
        // Maximum backups per user per day
        'max_daily_backups' => env('BACKUP_MAX_DAILY', 5),
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Configuration
    |--------------------------------------------------------------------------
    */
    'security' => [
        // Rate limiting for backup operations
        'rate_limit' => [
            'create' => '5,1', // 5 requests per minute
            'download' => '10,1', // 10 requests per minute
            'delete' => '3,1', // 3 requests per minute
        ],
        
        // IP whitelist for admin access (empty = no restriction)
        'admin_ips' => array_filter(explode(',', env('BACKUP_ADMIN_IPS', ''))),
        
        // File access restrictions
        'block_direct_access' => true,
        
        // Encryption for sensitive data
        'encrypt_backups' => env('BACKUP_ENCRYPT', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Monitoring Configuration
    |--------------------------------------------------------------------------
    */
    'monitoring' => [
        // Email notifications
        'notifications' => [
            'enabled' => env('BACKUP_NOTIFICATIONS', true),
            'email' => env('BACKUP_NOTIFICATION_EMAIL', 'admin@yourdomain.com'),
            'on_success' => false, // Notify on successful backup
            'on_failure' => true, // Notify on backup failure
            'on_cleanup' => true, // Notify on cleanup operations
        ],
        
        // Disk space monitoring
        'disk_space' => [
            'warning_threshold' => 80, // Percentage
            'critical_threshold' => 90, // Percentage
            'check_interval' => 3600, // Seconds
        ],
        
        // Backup health checks
        'health_checks' => [
            'verify_file_integrity' => true,
            'check_file_size' => true,
            'validate_sql_syntax' => false, // Resource intensive
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Performance Configuration
    |--------------------------------------------------------------------------
    */
    'performance' => [
        // MySQL dump options
        'mysqldump_options' => [
            '--single-transaction',
            '--routines',
            '--triggers',
            '--quick',
            '--lock-tables=false',
        ],
        
        // Memory limits
        'memory_limit' => '512M',
        'max_execution_time' => 300, // 5 minutes
        
        // Concurrent backup limit
        'max_concurrent_backups' => 1,
        
        // Background processing
        'queue_backups' => env('BACKUP_QUEUE', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging Configuration
    |--------------------------------------------------------------------------
    */
    'logging' => [
        'channel' => 'backup',
        'level' => 'info',
        'retention_days' => 90,
        
        'events' => [
            'backup_created' => true,
            'backup_downloaded' => true,
            'backup_deleted' => true,
            'backup_failed' => true,
            'cleanup_performed' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Maintenance Configuration
    |--------------------------------------------------------------------------
    */
    'maintenance' => [
        // Automatic cleanup
        'auto_cleanup' => [
            'enabled' => env('BACKUP_AUTO_CLEANUP', true),
            'schedule' => '0 2 * * *', // Daily at 2 AM
            'retention_days' => 30,
        ],
        
        // Health monitoring
        'health_monitoring' => [
            'enabled' => true,
            'check_interval' => 3600, // 1 hour
            'alert_threshold' => 3, // Failed checks before alert
        ],
        
        // Backup verification
        'verification' => [
            'enabled' => env('BACKUP_VERIFICATION', false),
            'sample_size' => 1000, // Number of records to verify
            'verify_tables' => ['users', 'fab_orders', 'products'], // Key tables
        ],
    ],
];
