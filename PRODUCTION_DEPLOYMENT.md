# Production Deployment Guide - Backup Management System

## Pre-Deployment Checklist

### 1. Server Requirements
- [ ] **MySQL/MariaDB** with `mysqldump` command available
- [ ] **PHP 8.1+** with `exec()` function enabled
- [ ] **Laravel 10+** application
- [ ] **Web server** (Apache/Nginx) with proper permissions
- [ ] **Disk space** for backup files (recommend 2-3x database size)

### 2. Database User Permissions
The MySQL user needs these permissions:
```sql
GRANT SELECT, LOCK TABLES, SHOW VIEW, TRIGGER ON your_database.* TO 'your_user'@'localhost';
FLUSH PRIVILEGES;
```

### 3. File System Permissions
```bash
# Create backup directory
sudo mkdir -p /path/to/your/app/storage/app/backups
sudo chown -R www-data:www-data /path/to/your/app/storage/app/backups
sudo chmod -R 755 /path/to/your/app/storage/app/backups
```

## Deployment Steps

### Step 1: Upload Files
```bash
# Upload the following files to production:
- app/Models/Backup.php
- app/Http/Controllers/BackupController.php
- database/migrations/2025_10_21_154624_create_backups_table.php
- resources/views/backups/index.blade.php
- resources/views/backups/create.blade.php
- resources/views/layouts/main-sidebar.blade.php (updated)
- routes/web.php (updated)
```

### Step 2: Run Migration
```bash
# SSH into production server
cd /path/to/your/laravel/app

# Run the migration
php artisan migrate --path=database/migrations/2025_10_21_154624_create_backups_table.php
```

### Step 3: Set Production Environment Variables
Update your `.env` file:
```env
# Database configuration (already set)
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=prodapp-353035398341
DB_USERNAME=root
DB_PASSWORD=rootroot

# Production settings
APP_ENV=production
APP_DEBUG=false
LOG_LEVEL=error

# Backup settings (optional)
BACKUP_RETENTION_DAYS=30
BACKUP_MAX_SIZE_MB=1000
```

### Step 4: Clear Caches
```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

### Step 5: Test Backup Functionality
```bash
# Test mysqldump availability
mysqldump --version

# Test database connection
php artisan tinker
>>> DB::connection()->getPdo();
```

## Production Configuration

### 1. Web Server Configuration

#### Apache (.htaccess)
```apache
# Add to .htaccess in storage/app/backups/
<Files "*.sql">
    Order Allow,Deny
    Deny from all
</Files>
```

#### Nginx
```nginx
# Add to nginx config
location /storage/app/backups/ {
    deny all;
    return 403;
}
```

### 2. Security Enhancements

#### BackupController Security
```php
// Add to BackupController constructor
public function __construct()
{
    $this->middleware('auth');
    $this->middleware('role:Administrateur');
    $this->middleware('throttle:5,1'); // Limit to 5 requests per minute
}
```

#### File Access Control
```php
// Add to BackupController download method
public function download(Backup $backup)
{
    // Additional security check
    if (!auth()->user()->hasRole('Administrateur')) {
        abort(403, 'Unauthorized access');
    }
    
    // Rest of the method...
}
```

### 3. Monitoring Setup

#### Log Monitoring
```bash
# Monitor backup operations
tail -f storage/logs/laravel.log | grep -i backup
```

#### Disk Space Monitoring
```bash
# Check backup directory size
du -sh storage/app/backups/

# Set up automated alerts when disk usage > 80%
df -h | awk '$5 > 80 {print $0}'
```

### 4. Automated Cleanup (Optional)

#### Create Cleanup Command
```bash
php artisan make:command CleanupOldBackups
```

#### CleanupOldBackups.php
```php
<?php

namespace App\Console\Commands;

use App\Models\Backup;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CleanupOldBackups extends Command
{
    protected $signature = 'backups:cleanup {--days=30}';
    protected $description = 'Clean up old backup files';

    public function handle()
    {
        $days = $this->option('days');
        $cutoffDate = Carbon::now()->subDays($days);
        
        $oldBackups = Backup::where('created_at', '<', $cutoffDate)->get();
        
        foreach ($oldBackups as $backup) {
            if (file_exists($backup->file_path)) {
                unlink($backup->file_path);
            }
            $backup->delete();
        }
        
        $this->info("Cleaned up {$oldBackups->count()} old backups");
    }
}
```

#### Schedule Cleanup
Add to `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('backups:cleanup --days=30')->daily();
}
```

## Testing in Production

### 1. Functional Tests
```bash
# Test backup creation
curl -X POST http://your-domain.com/backups \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "description=Test backup" \
  -b "your_session_cookie"

# Test backup download
curl -O http://your-domain.com/backups/1/download \
  -b "your_session_cookie"
```

### 2. Performance Tests
```bash
# Test with large database
time mysqldump --host=localhost --user=root --password=rootroot prodapp-353035398341 > test_backup.sql
```

### 3. Security Tests
- [ ] Verify only administrators can access backup pages
- [ ] Test file download restrictions
- [ ] Verify backup files are not accessible via direct URL
- [ ] Test input validation and SQL injection prevention

## Maintenance Procedures

### Daily
- [ ] Check backup creation logs
- [ ] Monitor disk space usage
- [ ] Verify backup file integrity

### Weekly
- [ ] Test backup restoration process
- [ ] Review backup file sizes and growth
- [ ] Check for failed backup attempts

### Monthly
- [ ] Archive old backups to external storage
- [ ] Review and update backup retention policy
- [ ] Test disaster recovery procedures

## Troubleshooting

### Common Issues

#### 1. "mysqldump: command not found"
```bash
# Install MySQL client tools
sudo apt-get install mysql-client  # Ubuntu/Debian
sudo yum install mysql  # CentOS/RHEL
```

#### 2. "Permission denied" errors
```bash
# Fix permissions
sudo chown -R www-data:www-data storage/app/backups/
sudo chmod -R 755 storage/app/backups/
```

#### 3. "Database connection failed"
- Check database credentials in `.env`
- Verify MySQL service is running
- Test connection: `mysql -h localhost -u root -p`

#### 4. "File too large" errors
- Increase PHP memory limit: `memory_limit = 512M`
- Increase max execution time: `max_execution_time = 300`
- Consider splitting large databases

### Emergency Procedures

#### Restore from Backup
```bash
# Stop web server
sudo systemctl stop apache2  # or nginx

# Restore database
mysql -h localhost -u root -p prodapp-353035398341 < backup_file.sql

# Start web server
sudo systemctl start apache2  # or nginx
```

#### Manual Backup Creation
```bash
# Create manual backup
mysqldump --host=localhost --user=root --password=rootroot \
  --single-transaction --routines --triggers \
  prodapp-353035398341 > manual_backup_$(date +%Y%m%d_%H%M%S).sql
```

## Security Considerations

### 1. File Access
- Backup files should not be accessible via web browser
- Use proper web server configuration to block direct access
- Consider encrypting backup files for sensitive data

### 2. Database Security
- Use dedicated MySQL user with minimal required permissions
- Regularly rotate database passwords
- Monitor database access logs

### 3. Application Security
- Implement rate limiting for backup operations
- Add IP whitelisting for admin access
- Regular security updates and patches

## Performance Optimization

### 1. Database Optimization
```sql
-- Optimize tables before backup
OPTIMIZE TABLE table_name;

-- Check table sizes
SELECT 
    table_name,
    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'Size (MB)'
FROM information_schema.tables
WHERE table_schema = 'your_database_name'
ORDER BY (data_length + index_length) DESC;
```

### 2. Backup Optimization
- Use `--single-transaction` for InnoDB tables
- Consider `--quick` for large tables
- Use compression for storage: `gzip backup_file.sql`

### 3. Storage Optimization
- Implement backup rotation
- Use symbolic links for backup organization
- Consider cloud storage for long-term retention

## Monitoring and Alerts

### 1. Log Monitoring
```bash
# Set up log monitoring
echo "*/5 * * * * /usr/bin/tail -n 100 /path/to/app/storage/logs/laravel.log | grep -i 'backup.*error' | mail -s 'Backup Error Alert' admin@yourdomain.com" | crontab -
```

### 2. Disk Space Monitoring
```bash
# Disk space alert script
#!/bin/bash
USAGE=$(df /path/to/backups | awk 'NR==2 {print $5}' | sed 's/%//')
if [ $USAGE -gt 80 ]; then
    echo "Backup disk usage is at ${USAGE}%" | mail -s "Disk Space Alert" admin@yourdomain.com
fi
```

### 3. Backup Success Monitoring
```bash
# Check if backup was created today
if [ ! -f "/path/to/backups/backup_$(date +%Y-%m-%d)*.sql" ]; then
    echo "No backup created today" | mail -s "Backup Missing" admin@yourdomain.com
fi
```

This deployment guide ensures a secure, reliable, and maintainable backup system in your production environment.
