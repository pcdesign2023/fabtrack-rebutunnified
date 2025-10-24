# Rebut Hors Production - Manual Production Deployment Guide

## 🚀 Production Deployment Steps

### **1. Files to Deploy**

#### **Database Migrations**
- `database/migrations/2025_10_23_184404_create_rebut_hors_prod_table.php`
- `database/migrations/2025_10_23_185145_add_created_by_to_rebut_hors_prod_table.php`
- `database/migrations/2025_10_23_191121_add_demandeur_to_rebut_hors_prod_table.php`

#### **Model**
- `app/Models/RebutHorsProd.php`

#### **Controller**
- `app/Http/Controllers/RebutHorsProdController.php`

#### **Views**
- `resources/views/rebut-hors-prod/index.blade.php`
- `resources/views/rebut-hors-prod/create.blade.php`
- `resources/views/rebut-hors-prod/edit.blade.php`
- `resources/views/rebut-hors-prod/show.blade.php`

#### **Routes**
- Update `routes/web.php` (add rebut-hors-prod routes)

#### **Navigation**
- Update `resources/views/layouts/main-sidebar.blade.php`

### **2. SSH Deployment Commands**

```bash
# 1. Connect to production server
ssh user@your-production-server.com

# 2. Navigate to project directory
cd /path/to/your/laravel/project

# 3. Pull latest changes (if using git)
git pull origin main

# 4. Upload files via SFTP/SCP
# Upload the files listed above to their respective directories

# 5. Run migrations
php artisan migrate

# 6. Clear caches
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

# 7. Set proper permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# 8. Restart web server (if needed)
sudo systemctl restart nginx
# or
sudo systemctl restart apache2
```

### **3. File Upload Commands (SFTP)**

```bash
# Upload migrations
sftp user@your-production-server.com
put database/migrations/2025_10_23_184404_create_rebut_hors_prod_table.php /path/to/project/database/migrations/
put database/migrations/2025_10_23_185145_add_created_by_to_rebut_hors_prod_table.php /path/to/project/database/migrations/
put database/migrations/2025_10_23_191121_add_demandeur_to_rebut_hors_prod_table.php /path/to/project/database/migrations/

# Upload model
put app/Models/RebutHorsProd.php /path/to/project/app/Models/

# Upload controller
put app/Http/Controllers/RebutHorsProdController.php /path/to/project/app/Http/Controllers/

# Upload views
put resources/views/rebut-hors-prod/index.blade.php /path/to/project/resources/views/rebut-hors-prod/
put resources/views/rebut-hors-prod/create.blade.php /path/to/project/resources/views/rebut-hors-prod/
put resources/views/rebut-hors-prod/edit.blade.php /path/to/project/resources/views/rebut-hors-prod/
put resources/views/rebut-hors-prod/show.blade.php /path/to/project/resources/views/rebut-hors-prod/

# Upload updated files
put routes/web.php /path/to/project/routes/
put resources/views/layouts/main-sidebar.blade.php /path/to/project/resources/views/layouts/

quit
```

### **4. Manual File Upload (Alternative)**

If you prefer to upload files manually:

1. **Create directories on production:**
```bash
mkdir -p /path/to/project/resources/views/rebut-hors-prod
```

2. **Upload each file individually using your preferred method:**
   - FTP client (FileZilla, WinSCP, etc.)
   - cPanel File Manager
   - Direct file upload via hosting panel

### **5. Database Migration Commands**

```bash
# Check migration status
php artisan migrate:status

# Run specific migrations
php artisan migrate --path=database/migrations/2025_10_23_184404_create_rebut_hors_prod_table.php
php artisan migrate --path=database/migrations/2025_10_23_185145_add_created_by_to_rebut_hors_prod_table.php
php artisan migrate --path=database/migrations/2025_10_23_191121_add_demandeur_to_rebut_hors_prod_table.php

# Or run all pending migrations
php artisan migrate
```

### **6. Verification Steps**

```bash
# 1. Check if routes are registered
php artisan route:list | grep rebut

# 2. Test model
php artisan tinker
>>> use App\Models\RebutHorsProd;
>>> RebutHorsProd::count();

# 3. Check database table
php artisan tinker
>>> use Illuminate\Support\Facades\Schema;
>>> Schema::hasTable('rebut_hors_prod');

# 4. Verify table structure
php artisan tinker
>>> use Illuminate\Support\Facades\Schema;
>>> Schema::getColumnListing('rebut_hors_prod');
```

### **7. Troubleshooting**

#### **Common Issues:**

1. **Migration Error:**
```bash
# If migration fails, check table structure
php artisan tinker
>>> use Illuminate\Support\Facades\DB;
>>> DB::select("DESCRIBE rebut_hors_prod");
```

2. **Route Not Found:**
```bash
# Clear route cache
php artisan route:clear
php artisan config:clear
```

3. **View Not Found:**
```bash
# Clear view cache
php artisan view:clear
```

4. **Permission Issues:**
```bash
# Fix permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### **8. Post-Deployment Checklist**

- [ ] All files uploaded successfully
- [ ] Migrations run without errors
- [ ] Routes are registered (`php artisan route:list | grep rebut`)
- [ ] Database table exists with correct structure
- [ ] Navigation menu shows "Rebut Hors Production"
- [ ] Create form loads without errors
- [ ] Dynamic component loading works
- [ ] Form submission works
- [ ] Data displays in index view
- [ ] Edit/Delete functionality works

### **9. Rollback Plan**

If issues occur, you can rollback:

```bash
# Rollback specific migration
php artisan migrate:rollback --step=1

# Or rollback all migrations
php artisan migrate:reset

# Remove files manually
rm -rf resources/views/rebut-hors-prod/
rm app/Models/RebutHorsProd.php
rm app/Http/Controllers/RebutHorsProdController.php
```

### **10. Security Notes**

- Ensure proper file permissions (755 for directories, 644 for files)
- Verify .env file has correct database credentials
- Check that storage directory is writable
- Ensure web server can access all files

---

## 📋 Quick Deployment Script

Save this as `deploy_rebut_hors_prod.sh`:

```bash
#!/bin/bash
echo "🚀 Deploying Rebut Hors Production Feature..."

# Run migrations
echo "📊 Running migrations..."
php artisan migrate

# Clear caches
echo "🧹 Clearing caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

# Set permissions
echo "🔐 Setting permissions..."
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Verify deployment
echo "✅ Verifying deployment..."
php artisan route:list | grep rebut

echo "🎉 Deployment completed!"
```

Make it executable: `chmod +x deploy_rebut_hors_prod.sh`
Run it: `./deploy_rebut_hors_prod.sh`
