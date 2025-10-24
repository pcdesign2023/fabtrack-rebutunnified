#!/bin/bash

# Backup Management System Deployment Script
# Run this script on your production server

set -e  # Exit on any error

echo "🚀 Starting Backup Management System Deployment..."

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Configuration
APP_PATH="/path/to/your/laravel/app"  # Update this path
BACKUP_DIR="storage/app/backups"
WEB_USER="www-data"  # Update based on your web server user

echo -e "${BLUE}📋 Pre-deployment Checks...${NC}"

# Check if running as root or with sudo
if [[ $EUID -eq 0 ]]; then
   echo -e "${RED}❌ Please do not run this script as root. Use a regular user with sudo privileges.${NC}"
   exit 1
fi

# Check if Laravel app directory exists
if [ ! -d "$APP_PATH" ]; then
    echo -e "${RED}❌ Laravel app directory not found: $APP_PATH${NC}"
    echo "Please update the APP_PATH variable in this script."
    exit 1
fi

# Check if we're in the right directory
if [ ! -f "$APP_PATH/artisan" ]; then
    echo -e "${RED}❌ Laravel artisan file not found. Please check the APP_PATH.${NC}"
    exit 1
fi

cd "$APP_PATH"

echo -e "${GREEN}✅ Laravel app directory found${NC}"

# Check PHP version
PHP_VERSION=$(php -r "echo PHP_VERSION;")
echo -e "${BLUE}📋 PHP Version: $PHP_VERSION${NC}"

if ! php -r "if (version_compare(PHP_VERSION, '8.1.0', '<')) exit(1);"; then
    echo -e "${RED}❌ PHP 8.1+ required. Current version: $PHP_VERSION${NC}"
    exit 1
fi

# Check if mysqldump is available
if ! command -v mysqldump &> /dev/null; then
    echo -e "${RED}❌ mysqldump command not found. Please install MySQL client tools.${NC}"
    echo "Ubuntu/Debian: sudo apt-get install mysql-client"
    echo "CentOS/RHEL: sudo yum install mysql"
    exit 1
fi

echo -e "${GREEN}✅ mysqldump command available${NC}"

# Check if exec() function is enabled
if ! php -r "if (!function_exists('exec')) exit(1);"; then
    echo -e "${RED}❌ exec() function is disabled. Please enable it in php.ini${NC}"
    exit 1
fi

echo -e "${GREEN}✅ exec() function enabled${NC}"

echo -e "${BLUE}📋 Creating backup directory...${NC}"

# Create backup directory
sudo mkdir -p "$APP_PATH/$BACKUP_DIR"
sudo chown -R $WEB_USER:$WEB_USER "$APP_PATH/$BACKUP_DIR"
sudo chmod -R 755 "$APP_PATH/$BACKUP_DIR"

echo -e "${GREEN}✅ Backup directory created and permissions set${NC}"

echo -e "${BLUE}📋 Running database migration...${NC}"

# Run the migration
php artisan migrate --path=database/migrations/2025_10_21_154624_create_backups_table.php

echo -e "${GREEN}✅ Database migration completed${NC}"

echo -e "${BLUE}📋 Clearing Laravel caches...${NC}"

# Clear caches
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

echo -e "${GREEN}✅ Caches cleared${NC}"

echo -e "${BLUE}📋 Testing database connection...${NC}"

# Test database connection
if php artisan tinker --execute="DB::connection()->getPdo(); echo 'Database connection successful';" > /dev/null 2>&1; then
    echo -e "${GREEN}✅ Database connection successful${NC}"
else
    echo -e "${RED}❌ Database connection failed. Please check your database configuration.${NC}"
    exit 1
fi

echo -e "${BLUE}📋 Testing mysqldump functionality...${NC}"

# Test mysqldump with current database
DB_NAME=$(php artisan tinker --execute="echo config('database.connections.mysql.database');" 2>/dev/null)
DB_USER=$(php artisan tinker --execute="echo config('database.connections.mysql.username');" 2>/dev/null)
DB_PASS=$(php artisan tinker --execute="echo config('database.connections.mysql.password');" 2>/dev/null)
DB_HOST=$(php artisan tinker --execute="echo config('database.connections.mysql.host');" 2>/dev/null)
DB_PORT=$(php artisan tinker --execute="echo config('database.connections.mysql.port');" 2>/dev/null)

if mysqldump --host=$DB_HOST --port=$DB_PORT --user=$DB_USER --password=$DB_PASS --single-transaction $DB_NAME > /dev/null 2>&1; then
    echo -e "${GREEN}✅ mysqldump test successful${NC}"
else
    echo -e "${RED}❌ mysqldump test failed. Please check database credentials and permissions.${NC}"
    exit 1
fi

echo -e "${BLUE}📋 Setting up file permissions...${NC}"

# Set proper permissions for all files
sudo chown -R $WEB_USER:$WEB_USER "$APP_PATH"
sudo chmod -R 755 "$APP_PATH/storage"
sudo chmod -R 755 "$APP_PATH/bootstrap/cache"

echo -e "${GREEN}✅ File permissions set${NC}"

echo -e "${BLUE}📋 Creating web server configuration...${NC}"

# Create .htaccess for backup directory (Apache)
if [ -f "$APP_PATH/public/.htaccess" ]; then
    cat > "$APP_PATH/$BACKUP_DIR/.htaccess" << 'EOF'
<Files "*.sql">
    Order Allow,Deny
    Deny from all
</Files>
EOF
    echo -e "${GREEN}✅ Apache .htaccess created for backup directory${NC}"
fi

echo -e "${BLUE}📋 Creating cleanup script...${NC}"

# Create cleanup script
cat > "$APP_PATH/cleanup_backups.sh" << 'EOF'
#!/bin/bash
# Cleanup old backup files (older than 30 days)

BACKUP_DIR="storage/app/backups"
RETENTION_DAYS=30

find "$BACKUP_DIR" -name "backup_*.sql" -type f -mtime +$RETENTION_DAYS -delete

echo "Cleaned up backup files older than $RETENTION_DAYS days"
EOF

chmod +x "$APP_PATH/cleanup_backups.sh"

echo -e "${GREEN}✅ Cleanup script created${NC}"

echo -e "${BLUE}📋 Setting up cron job for cleanup...${NC}"

# Add cron job for cleanup (commented out by default)
CRON_JOB="0 2 * * * cd $APP_PATH && ./cleanup_backups.sh >> storage/logs/backup_cleanup.log 2>&1"

if ! crontab -l 2>/dev/null | grep -q "cleanup_backups.sh"; then
    (crontab -l 2>/dev/null; echo "# Backup cleanup - uncomment to enable"; echo "# $CRON_JOB") | crontab -
    echo -e "${YELLOW}⚠️  Cron job added but commented out. Uncomment in crontab to enable automatic cleanup.${NC}"
else
    echo -e "${GREEN}✅ Cron job already exists${NC}"
fi

echo -e "${BLUE}📋 Final verification...${NC}"

# Check if all required files exist
REQUIRED_FILES=(
    "app/Models/Backup.php"
    "app/Http/Controllers/BackupController.php"
    "resources/views/backups/index.blade.php"
    "resources/views/backups/create.blade.php"
)

for file in "${REQUIRED_FILES[@]}"; do
    if [ -f "$APP_PATH/$file" ]; then
        echo -e "${GREEN}✅ $file exists${NC}"
    else
        echo -e "${RED}❌ $file missing${NC}"
        exit 1
    fi
done

echo -e "${GREEN}🎉 Backup Management System deployed successfully!${NC}"
echo ""
echo -e "${BLUE}📋 Next Steps:${NC}"
echo "1. Access the backup system at: Administration > Sauvegardes"
echo "2. Test creating a backup"
echo "3. Verify file permissions and security"
echo "4. Set up monitoring and alerts"
echo "5. Configure automated cleanup (uncomment cron job)"
echo ""
echo -e "${YELLOW}⚠️  Important Security Notes:${NC}"
echo "- Backup files are stored in: $APP_PATH/$BACKUP_DIR"
echo "- Ensure your web server blocks direct access to .sql files"
echo "- Regularly monitor disk space usage"
echo "- Test backup restoration procedures"
echo ""
echo -e "${BLUE}📋 Useful Commands:${NC}"
echo "- View backup logs: tail -f storage/logs/laravel.log | grep -i backup"
echo "- Check disk usage: du -sh $BACKUP_DIR"
echo "- Manual cleanup: ./cleanup_backups.sh"
echo "- Test mysqldump: mysqldump --version"
echo ""
echo -e "${GREEN}✅ Deployment completed successfully!${NC}"
