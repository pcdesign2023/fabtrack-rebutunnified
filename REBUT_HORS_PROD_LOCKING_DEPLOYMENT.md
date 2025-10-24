# Rebut Hors Production - Locking System Manual Deployment

## Overview
This guide covers the manual deployment of the locking system updates for the Rebut Hors Production feature.

## Files to Update

### 1. Database Migration
**File**: `database/migrations/2025_10_24_115620_add_status_and_updated_by_to_rebut_hors_prod_table.php`
- **Action**: Upload to production server
- **Location**: `database/migrations/`

### 2. Model Updates
**File**: `app/Models/RebutHorsProd.php`
- **Action**: Upload to production server
- **Location**: `app/Models/`

### 3. Controller Updates
**File**: `app/Http/Controllers/RebutHorsProdController.php`
- **Action**: Upload to production server
- **Location**: `app/Http/Controllers/`

### 4. View Updates
**File**: `resources/views/rebut-hors-prod/index.blade.php`
- **Action**: Upload to production server
- **Location**: `resources/views/rebut-hors-prod/`

### 5. Route Updates
**File**: `routes/web.php`
- **Action**: Upload to production server
- **Location**: `routes/`

## Manual Deployment Steps

### Step 1: Upload Files via SFTP/SSH

```bash
# Connect to your production server
ssh user@your-server.com

# Navigate to your Laravel project directory
cd /path/to/your/laravel/project
```

### Step 2: Upload the Files

Upload these files to your production server:

1. **Migration File**:
   ```bash
   # Upload to: database/migrations/
   scp database/migrations/2025_10_24_115620_add_status_and_updated_by_to_rebut_hors_prod_table.php user@server:/path/to/project/database/migrations/
   ```

2. **Model File**:
   ```bash
   # Upload to: app/Models/
   scp app/Models/RebutHorsProd.php user@server:/path/to/project/app/Models/
   ```

3. **Controller File**:
   ```bash
   # Upload to: app/Http/Controllers/
   scp app/Http/Controllers/RebutHorsProdController.php user@server:/path/to/project/app/Http/Controllers/
   ```

4. **View File**:
   ```bash
   # Upload to: resources/views/rebut-hors-prod/
   scp resources/views/rebut-hors-prod/index.blade.php user@server:/path/to/project/resources/views/rebut-hors-prod/
   ```

5. **Routes File**:
   ```bash
   # Upload to: routes/
   scp routes/web.php user@server:/path/to/project/routes/
   ```

### Step 3: Run Migration

```bash
# SSH into your production server
ssh user@your-server.com

# Navigate to your Laravel project
cd /path/to/your/laravel/project

# Run the specific migration
php artisan migrate --path=database/migrations/2025_10_24_115620_add_status_and_updated_by_to_rebut_hors_prod_table.php

# Or run all pending migrations
php artisan migrate
```

### Step 4: Clear Caches

```bash
# Clear application cache
php artisan cache:clear

# Clear config cache
php artisan config:clear

# Clear route cache
php artisan route:clear

# Clear view cache
php artisan view:clear

# Optimize for production
php artisan optimize
```

### Step 5: Set Permissions

```bash
# Set proper permissions for Laravel
chmod -R 755 storage
chmod -R 755 bootstrap/cache

# Set ownership (adjust user/group as needed)
chown -R www-data:www-data storage
chown -R www-data:www-data bootstrap/cache
```

### Step 6: Restart Web Server

```bash
# For Apache
sudo systemctl restart apache2

# For Nginx
sudo systemctl restart nginx

# For PHP-FPM
sudo systemctl restart php8.1-fpm
```

## Verification Steps

### 1. Check Database Schema
```bash
# Connect to your database
mysql -u username -p database_name

# Check if new columns exist
DESCRIBE rebut_hors_prod;
```

Expected columns:
- `status` (BOOLEAN, default TRUE)
- `updated_by` (VARCHAR, nullable)

### 2. Test the Application
1. **Access the application** in your browser
2. **Navigate to** "Rebut Hors Production" page
3. **Create a new entry** and verify it shows as unlocked
4. **Click "Validate"** button to lock the entry
5. **Verify** the entry shows as locked (grayed out, no delete button)
6. **Try to edit** a locked entry - should be redirected with error
7. **Try to delete** a locked entry - should be redirected with error

### 3. Check Logs
```bash
# Check Laravel logs for any errors
tail -f storage/logs/laravel.log
```

## Rollback Plan (if needed)

### Rollback Migration
```bash
# Rollback the specific migration
php artisan migrate:rollback --path=database/migrations/2025_10_24_115620_add_status_and_updated_by_to_rebut_hors_prod_table.php

# Or rollback all migrations
php artisan migrate:rollback
```

### Restore Files
If you need to rollback, restore the previous versions of:
- `app/Models/RebutHorsProd.php`
- `app/Http/Controllers/RebutHorsProdController.php`
- `resources/views/rebut-hors-prod/index.blade.php`
- `routes/web.php`

## Troubleshooting

### Common Issues

1. **Migration Fails**:
   ```bash
   # Check if table exists
   php artisan tinker
   >>> Schema::hasTable('rebut_hors_prod')
   ```

2. **Permission Errors**:
   ```bash
   # Fix permissions
   sudo chown -R www-data:www-data /path/to/project
   sudo chmod -R 755 /path/to/project
   ```

3. **Cache Issues**:
   ```bash
   # Clear all caches
   php artisan cache:clear
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   ```

4. **Database Connection**:
   ```bash
   # Test database connection
   php artisan tinker
   >>> DB::connection()->getPdo();
   ```

## Post-Deployment Checklist

- [ ] Migration completed successfully
- [ ] New columns added to database
- [ ] Application loads without errors
- [ ] Rebut Hors Production page accessible
- [ ] Create new entry works
- [ ] Validate button works (locks entry)
- [ ] Locked entries show visual indicators
- [ ] Edit button disabled for locked entries
- [ ] Delete button hidden for locked entries
- [ ] Error messages display correctly
- [ ] No errors in Laravel logs

## Support

If you encounter any issues during deployment:

1. **Check Laravel logs**: `storage/logs/laravel.log`
2. **Verify file permissions**: Ensure web server can read all files
3. **Test database connection**: Ensure database is accessible
4. **Clear all caches**: Run all cache clear commands
5. **Restart web server**: Ensure changes are loaded

## Files Summary

| File | Location | Purpose |
|------|----------|---------|
| Migration | `database/migrations/` | Adds status and updated_by columns |
| Model | `app/Models/RebutHorsProd.php` | Updated with locking methods |
| Controller | `app/Http/Controllers/RebutHorsProdController.php` | Added locking logic |
| View | `resources/views/rebut-hors-prod/index.blade.php` | Updated UI for locking |
| Routes | `routes/web.php` | Added validate route |

The locking system is now ready for production deployment! 🚀
