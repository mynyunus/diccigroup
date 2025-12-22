#!/bin/bash

# Laravel Production Optimization Script
# Run this script before deploying to production

echo "🚀 Starting Laravel Production Optimization..."

# Clear all caches first
echo "📦 Clearing existing caches..."
php artisan optimize:clear

# Cache configuration
echo "⚙️  Caching configuration..."
php artisan config:cache

# Cache routes
echo "🛣️  Caching routes..."
php artisan route:cache

# Cache events
echo "📢 Caching events..."
php artisan event:cache

# Cache views
echo "👁️  Caching views..."
php artisan view:cache

# Optimize autoloader
echo "📚 Optimizing Composer autoloader..."
composer install --optimize-autoloader --no-dev

# Build assets
echo "🎨 Building production assets..."
npm run build

echo "✅ Optimization complete!"
echo ""
echo "Next steps:"
echo "1. Set APP_DEBUG=false in .env"
echo "2. Set APP_ENV=production in .env"
echo "3. Optimize images (see OPTIMIZATION.md)"
echo "4. Deploy to production"

