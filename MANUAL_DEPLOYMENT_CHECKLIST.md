# 🚀 Manual Production Deployment Checklist

## Pre-Deployment
- [ ] Backup production database
- [ ] Test feature locally
- [ ] Prepare all files for upload

## File Upload (via SFTP/FTP)
- [ ] Upload 3 migration files to `database/migrations/`
- [ ] Upload `RebutHorsProd.php` to `app/Models/`
- [ ] Upload `RebutHorsProdController.php` to `app/Http/Controllers/`
- [ ] Create directory `resources/views/rebut-hors-prod/`
- [ ] Upload 4 view files to `resources/views/rebut-hors-prod/`
- [ ] Update `routes/web.php` (add rebut-hors-prod routes)
- [ ] Update `main-sidebar.blade.php` (add menu item)
- [ ] Upload `deploy_rebut_hors_prod.sh` to project root

## SSH Commands
```bash
# 1. Connect to production
ssh user@your-server.com

# 2. Navigate to project
cd /path/to/laravel/project

# 3. Make script executable
chmod +x deploy_rebut_hors_prod.sh

# 4. Run deployment script
./deploy_rebut_hors_prod.sh

# 5. Or run manually:
php artisan migrate
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
chmod -R 755 storage bootstrap/cache
```

## Verification
- [ ] Routes registered: `php artisan route:list | grep rebut`
- [ ] Database table exists: `php artisan tinker` → `Schema::hasTable('rebut_hors_prod')`
- [ ] Model loads: `php artisan tinker` → `use App\Models\RebutHorsProd;`
- [ ] Access URL: `https://yourdomain.com/rebut-hors-prod`
- [ ] Menu item appears in sidebar
- [ ] Create form loads
- [ ] Dynamic component loading works
- [ ] Form submission works

## Post-Deployment
- [ ] Test all functionality
- [ ] Check error logs
- [ ] Monitor performance
- [ ] Inform users of new feature

## Rollback (if needed)
```bash
# Rollback migrations
php artisan migrate:rollback --step=3

# Remove files
rm -rf resources/views/rebut-hors-prod/
rm app/Models/RebutHorsProd.php
rm app/Http/Controllers/RebutHorsProdController.php

# Restore original files
# (restore routes/web.php and main-sidebar.blade.php from backup)
```
