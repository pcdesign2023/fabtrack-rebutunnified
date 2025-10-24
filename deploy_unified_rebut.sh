#!/bin/bash

# Unified Rebut System Deployment Script
# This script deploys the unified rebut system to production

echo "🚀 Starting Unified Rebut System Deployment..."

# Configuration
PROJECT_PATH="/path/to/project"
BACKUP_DIR="/backup/$(date +%Y%m%d_%H%M%S)"

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if running as root or with sudo
if [[ $EUID -eq 0 ]]; then
    print_warning "Running as root. Consider using a non-root user for deployment."
fi

# Create backup directory
print_status "Creating backup directory: $BACKUP_DIR"
mkdir -p "$BACKUP_DIR"

# Backup existing files
print_status "Backing up existing files..."
cp -r "$PROJECT_PATH/app/Models/RebutLaquage.php" "$BACKUP_DIR/" 2>/dev/null || true
cp -r "$PROJECT_PATH/app/Models/SerigraphieRebut.php" "$BACKUP_DIR/" 2>/dev/null || true
cp -r "$PROJECT_PATH/app/Models/ConformityDetail.php" "$BACKUP_DIR/" 2>/dev/null || true
cp -r "$PROJECT_PATH/routes/web.php" "$BACKUP_DIR/" 2>/dev/null || true
cp -r "$PROJECT_PATH/resources/views/layouts/main-sidebar.blade.php" "$BACKUP_DIR/" 2>/dev/null || true

# Navigate to project directory
cd "$PROJECT_PATH" || {
    print_error "Failed to navigate to project directory: $PROJECT_PATH"
    exit 1
}

# Upload new files (assuming files are in current directory)
print_status "Deploying new files..."

# Model files
if [ -f "app/Models/RebutLaquage.php" ]; then
    cp "app/Models/RebutLaquage.php" "$PROJECT_PATH/app/Models/"
    print_status "✓ RebutLaquage.php deployed"
else
    print_warning "RebutLaquage.php not found in current directory"
fi

if [ -f "app/Models/SerigraphieRebut.php" ]; then
    cp "app/Models/SerigraphieRebut.php" "$PROJECT_PATH/app/Models/"
    print_status "✓ SerigraphieRebut.php deployed"
else
    print_warning "SerigraphieRebut.php not found in current directory"
fi

if [ -f "app/Models/ConformityDetail.php" ]; then
    cp "app/Models/ConformityDetail.php" "$PROJECT_PATH/app/Models/"
    print_status "✓ ConformityDetail.php deployed"
else
    print_warning "ConformityDetail.php not found in current directory"
fi

# Controller files
if [ -f "app/Http/Controllers/UnifiedRebutController.php" ]; then
    cp "app/Http/Controllers/UnifiedRebutController.php" "$PROJECT_PATH/app/Http/Controllers/"
    print_status "✓ UnifiedRebutController.php deployed"
else
    print_warning "UnifiedRebutController.php not found in current directory"
fi

# View files
if [ -d "resources/views/unified-rebut" ]; then
    cp -r "resources/views/unified-rebut" "$PROJECT_PATH/resources/views/"
    print_status "✓ unified-rebut views deployed"
else
    print_warning "unified-rebut views not found in current directory"
fi

# Route files
if [ -f "routes/web.php" ]; then
    cp "routes/web.php" "$PROJECT_PATH/routes/"
    print_status "✓ web.php deployed"
else
    print_warning "web.php not found in current directory"
fi

# Sidebar files
if [ -f "resources/views/layouts/main-sidebar.blade.php" ]; then
    cp "resources/views/layouts/main-sidebar.blade.php" "$PROJECT_PATH/resources/views/layouts/"
    print_status "✓ main-sidebar.blade.php deployed"
else
    print_warning "main-sidebar.blade.php not found in current directory"
fi

# Migration files
if [ -f "database/migrations/2025_10_24_192627_add_status_to_rebut_laquage_table.php" ]; then
    cp "database/migrations/2025_10_24_192627_add_status_to_rebut_laquage_table.php" "$PROJECT_PATH/database/migrations/"
    print_status "✓ rebut_laquage migration deployed"
else
    print_warning "rebut_laquage migration not found in current directory"
fi

if [ -f "database/migrations/2025_10_24_192632_add_status_to_serigraphie_rebuts_table.php" ]; then
    cp "database/migrations/2025_10_24_192632_add_status_to_serigraphie_rebuts_table.php" "$PROJECT_PATH/database/migrations/"
    print_status "✓ serigraphie_rebuts migration deployed"
else
    print_warning "serigraphie_rebuts migration not found in current directory"
fi

if [ -f "database/migrations/2025_10_24_192637_add_status_to_conformity_details_table.php" ]; then
    cp "database/migrations/2025_10_24_192637_add_status_to_conformity_details_table.php" "$PROJECT_PATH/database/migrations/"
    print_status "✓ conformity_details migration deployed"
else
    print_warning "conformity_details migration not found in current directory"
fi

# Set proper permissions
print_status "Setting file permissions..."
chmod -R 755 "$PROJECT_PATH/app/Models/"
chmod -R 755 "$PROJECT_PATH/app/Http/Controllers/"
chmod -R 755 "$PROJECT_PATH/resources/views/"
chmod -R 755 "$PROJECT_PATH/database/migrations/"

# Run migrations
print_status "Running database migrations..."

# Run rebut_laquage migration
if php artisan migrate --path=database/migrations/2025_10_24_192627_add_status_to_rebut_laquage_table.php; then
    print_status "✓ rebut_laquage migration completed"
else
    print_error "❌ rebut_laquage migration failed"
    exit 1
fi

# Run serigraphie_rebuts migration
if php artisan migrate --path=database/migrations/2025_10_24_192632_add_status_to_serigraphie_rebuts_table.php; then
    print_status "✓ serigraphie_rebuts migration completed"
else
    print_error "❌ serigraphie_rebuts migration failed"
    exit 1
fi

# Run conformity_details migration
if php artisan migrate --path=database/migrations/2025_10_24_192637_add_status_to_conformity_details_table.php; then
    print_status "✓ conformity_details migration completed"
else
    print_error "❌ conformity_details migration failed"
    exit 1
fi

# Clear caches
print_status "Clearing Laravel caches..."
php artisan route:clear
php artisan config:clear
php artisan view:clear
php artisan cache:clear

# Test deployment
print_status "Testing deployment..."

# Test routes
if php artisan route:list | grep -q "unified-rebut"; then
    print_status "✓ Routes registered successfully"
else
    print_warning "⚠ Routes not found - check route registration"
fi

# Test models
if php artisan tinker --execute="new \App\Models\RebutLaquage(); echo 'Models working';" > /dev/null 2>&1; then
    print_status "✓ Models loaded successfully"
else
    print_warning "⚠ Model loading test failed"
fi

# Test controller
if php artisan tinker --execute="new \App\Http\Controllers\UnifiedRebutController(); echo 'Controller working';" > /dev/null 2>&1; then
    print_status "✓ Controller loaded successfully"
else
    print_warning "⚠ Controller loading test failed"
fi

# Final status
print_status "🎉 Unified Rebut System Deployment Completed!"
print_status "📁 Backup created at: $BACKUP_DIR"
print_status "🌐 Access the system at: Administration → Rebut Unifiés"

echo ""
echo "📋 Post-Deployment Checklist:"
echo "  [ ] All files uploaded"
echo "  [ ] Migrations completed"
echo "  [ ] Caches cleared"
echo "  [ ] Permissions set"
echo "  [ ] Routes registered"
echo "  [ ] Models working"
echo "  [ ] Controller accessible"
echo "  [ ] Navigation updated"
echo ""
echo "🔍 Next Steps:"
echo "  1. Test the unified rebut system in browser"
echo "  2. Verify component names are displaying correctly"
echo "  3. Test bulk validation functionality"
echo "  4. Test individual validation buttons"
echo "  5. Check all filter options"
echo ""
echo "📞 Support: Check logs if issues occur"
echo "📊 Logs: storage/logs/laravel.log"
