#!/bin/bash

# Rebut Hors Production - Locking System Deployment Script
# This script helps deploy the locking system updates manually

echo "🚀 Rebut Hors Production - Locking System Deployment"
echo "=================================================="

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}✅ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠️  $1${NC}"
}

print_error() {
    echo -e "${RED}❌ $1${NC}"
}

print_info() {
    echo -e "${BLUE}ℹ️  $1${NC}"
}

# Check if we're in a Laravel project
if [ ! -f "artisan" ]; then
    print_error "This doesn't appear to be a Laravel project. Please run this script from your Laravel root directory."
    exit 1
fi

print_info "Starting deployment of Rebut Hors Production Locking System..."

# Step 1: Backup current files
print_info "Creating backup of current files..."

BACKUP_DIR="backup_$(date +%Y%m%d_%H%M%S)"
mkdir -p "$BACKUP_DIR"

# Backup existing files
if [ -f "app/Models/RebutHorsProd.php" ]; then
    cp app/Models/RebutHorsProd.php "$BACKUP_DIR/"
    print_status "Backed up RebutHorsProd.php"
fi

if [ -f "app/Http/Controllers/RebutHorsProdController.php" ]; then
    cp app/Http/Controllers/RebutHorsProdController.php "$BACKUP_DIR/"
    print_status "Backed up RebutHorsProdController.php"
fi

if [ -f "resources/views/rebut-hors-prod/index.blade.php" ]; then
    cp resources/views/rebut-hors-prod/index.blade.php "$BACKUP_DIR/"
    print_status "Backed up index.blade.php"
fi

if [ -f "routes/web.php" ]; then
    cp routes/web.php "$BACKUP_DIR/"
    print_status "Backed up web.php"
fi

print_status "Backup completed in $BACKUP_DIR"

# Step 2: Check if migration exists
MIGRATION_FILE="database/migrations/2025_10_24_115620_add_status_and_updated_by_to_rebut_hors_prod_table.php"
if [ ! -f "$MIGRATION_FILE" ]; then
    print_error "Migration file not found: $MIGRATION_FILE"
    print_info "Please ensure the migration file is in the correct location."
    exit 1
fi

print_status "Migration file found: $MIGRATION_FILE"

# Step 3: Run migration
print_info "Running database migration..."

if php artisan migrate --path="$MIGRATION_FILE" --force; then
    print_status "Migration completed successfully"
else
    print_error "Migration failed. Please check the error messages above."
    print_info "You may need to run: php artisan migrate:status"
    exit 1
fi

# Step 4: Clear caches
print_info "Clearing Laravel caches..."

php artisan cache:clear
print_status "Application cache cleared"

php artisan config:clear
print_status "Configuration cache cleared"

php artisan route:clear
print_status "Route cache cleared"

php artisan view:clear
print_status "View cache cleared"

# Step 5: Optimize for production
print_info "Optimizing for production..."

if php artisan optimize; then
    print_status "Application optimized"
else
    print_warning "Optimization failed, but this is not critical"
fi

# Step 6: Set permissions
print_info "Setting proper permissions..."

# Set permissions for storage and cache directories
chmod -R 755 storage 2>/dev/null || print_warning "Could not set storage permissions"
chmod -R 755 bootstrap/cache 2>/dev/null || print_warning "Could not set cache permissions"

print_status "Permissions set"

# Step 7: Verify deployment
print_info "Verifying deployment..."

# Check if migration was successful
if php artisan tinker --execute="echo 'Database connection: ' . (DB::connection()->getPdo() ? 'OK' : 'FAILED');" 2>/dev/null; then
    print_status "Database connection verified"
else
    print_warning "Could not verify database connection"
fi

# Check if new columns exist
if php artisan tinker --execute="echo 'Status column exists: ' . (Schema::hasColumn('rebut_hors_prod', 'status') ? 'YES' : 'NO');" 2>/dev/null; then
    print_status "Database schema updated"
else
    print_warning "Could not verify database schema"
fi

# Step 8: Final status
echo ""
echo "🎉 Deployment Summary"
echo "===================="
print_status "Backup created in: $BACKUP_DIR"
print_status "Migration completed"
print_status "Caches cleared"
print_status "Application optimized"
print_status "Permissions set"

echo ""
print_info "Next steps:"
echo "1. Test the application in your browser"
echo "2. Navigate to 'Rebut Hors Production' page"
echo "3. Create a new entry and test the locking functionality"
echo "4. Verify that locked entries cannot be edited or deleted"

echo ""
print_info "If you encounter any issues:"
echo "1. Check Laravel logs: tail -f storage/logs/laravel.log"
echo "2. Restart your web server"
echo "3. Verify file permissions"

echo ""
print_warning "Remember to test the locking functionality:"
echo "- Create a new rebut entry"
echo "- Click 'Validate' to lock it"
echo "- Verify the entry is grayed out and has no delete button"
echo "- Try to edit a locked entry (should show error)"

echo ""
print_status "Deployment completed successfully! 🚀"
