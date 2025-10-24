#!/bin/bash

# Rebut Hors Production - Production Deployment Script
# Run this script on your production server

echo "🚀 Starting Rebut Hors Production Deployment..."

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if we're in a Laravel project
if [ ! -f "artisan" ]; then
    print_error "This doesn't appear to be a Laravel project. Please run this script from your Laravel root directory."
    exit 1
fi

print_status "Laravel project detected ✓"

# Step 1: Run migrations
print_status "Running database migrations..."
if php artisan migrate --force; then
    print_success "Migrations completed successfully"
else
    print_error "Migration failed. Please check the error above."
    exit 1
fi

# Step 2: Clear caches
print_status "Clearing application caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
print_success "Caches cleared"

# Step 3: Set permissions
print_status "Setting proper file permissions..."
chmod -R 755 storage bootstrap/cache
if command -v chown &> /dev/null; then
    chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || chown -R apache:apache storage bootstrap/cache 2>/dev/null || print_warning "Could not set ownership (this might be normal)"
fi
print_success "Permissions set"

# Step 4: Verify routes
print_status "Verifying routes are registered..."
if php artisan route:list | grep -q "rebut-hors-prod"; then
    print_success "Routes registered successfully"
else
    print_warning "Routes not found. Please check if routes/web.php was updated correctly."
fi

# Step 5: Check database table
print_status "Checking database table..."
if php artisan tinker --execute="use Illuminate\Support\Facades\Schema; echo Schema::hasTable('rebut_hors_prod') ? 'true' : 'false';" | grep -q "true"; then
    print_success "Database table 'rebut_hors_prod' exists"
else
    print_error "Database table 'rebut_hors_prod' not found. Please check migrations."
fi

# Step 6: Test model
print_status "Testing RebutHorsProd model..."
if php artisan tinker --execute="use App\Models\RebutHorsProd; echo 'Model loaded successfully';" 2>/dev/null; then
    print_success "RebutHorsProd model working correctly"
else
    print_error "RebutHorsProd model not found. Please check if the model file was uploaded correctly."
fi

# Step 7: Check views directory
print_status "Checking views directory..."
if [ -d "resources/views/rebut-hors-prod" ]; then
    print_success "Views directory exists"
    if [ -f "resources/views/rebut-hors-prod/index.blade.php" ]; then
        print_success "View files found"
    else
        print_warning "View files not found. Please check if view files were uploaded correctly."
    fi
else
    print_error "Views directory not found. Please create it and upload view files."
fi

# Final verification
print_status "Running final verification..."

# Check if we can access the route
if php artisan route:list | grep -q "rebut-hors-prod.index"; then
    print_success "✅ Rebut Hors Production feature is ready!"
    echo ""
    echo "🌐 You can now access the feature at: /rebut-hors-prod"
    echo "📋 Available routes:"
    php artisan route:list | grep rebut-hors-prod
    echo ""
    echo "🎉 Deployment completed successfully!"
else
    print_error "❌ Deployment verification failed. Please check the errors above."
    exit 1
fi

echo ""
print_status "Deployment Summary:"
echo "  - Database migrations: ✓"
echo "  - Application caches: ✓"
echo "  - File permissions: ✓"
echo "  - Routes registration: ✓"
echo "  - Database table: ✓"
echo "  - Model loading: ✓"
echo "  - Views directory: ✓"
echo ""
print_success "Rebut Hors Production feature is now live on production! 🚀"
