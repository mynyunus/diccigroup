# Project Optimization Guide

## Laravel Optimizations

### 1. Cache Commands (Run in Production)

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache events
php artisan event:cache

# Cache views (already cached)
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

### 2. Build Assets for Production

```bash
# Build optimized assets
npm run build

# This will create minified CSS and JS files in public/build
```

## Image Optimization

### Current Image Sizes
- Largest: `OfisDicci.jpg` (123KB)
- Most images are between 69KB - 123KB

### Recommendations

1. **Compress Images** using tools like:
   - [TinyPNG](https://tinypng.com/) - For PNG/JPG
   - [Squoosh](https://squoosh.app/) - Google's image optimizer
   - [ImageOptim](https://imageoptim.com/) - For Mac

2. **Use WebP Format** where possible:
   - Better compression than JPG/PNG
   - Already using for `AGKM.webp`

3. **Lazy Loading**: Already implemented in views

4. **Responsive Images**: Consider using `srcset` for different screen sizes

### Image Optimization Script

```bash
# Install image optimization tools (optional)
# For Mac:
brew install imagemagick

# Compress images (example)
find public/img -type f \( -name "*.jpg" -o -name "*.jpeg" -o -name "*.png" \) -exec mogrify -quality 85 -strip {} \;
```

## Database Optimizations

### 1. Add Indexes (if needed)

Check if these columns have indexes:
- `products.is_active`
- `products.order`
- `team_members.is_active`
- `team_members.order`
- `news.status`
- `news.published_at`

### 2. Query Optimizations

- ✅ News pagination added (12 items per page)
- ✅ Queries use `where()` with indexes
- ✅ No N+1 queries detected

## Performance Checklist

### Before Production Deployment

- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan event:cache`
- [ ] Run `php artisan view:cache`
- [ ] Run `composer install --optimize-autoloader --no-dev`
- [ ] Run `npm run build`
- [ ] Optimize images (reduce file sizes)
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Set `APP_ENV=production` in `.env`
- [ ] Enable OPcache in PHP
- [ ] Configure proper cache driver (Redis recommended for production)

### Server Optimizations

1. **OPcache** - Enable in `php.ini`:
   ```ini
   opcache.enable=1
   opcache.memory_consumption=128
   opcache.max_accelerated_files=10000
   opcache.validate_timestamps=0
   ```

2. **Redis** for caching (recommended):
   ```env
   CACHE_DRIVER=redis
   SESSION_DRIVER=redis
   QUEUE_CONNECTION=redis
   ```

3. **CDN** - Consider using CDN for static assets

## Monitoring

### Check Performance

```bash
# Check route cache
php artisan route:list

# Check config cache
php artisan config:show

# Clear all caches (development only)
php artisan optimize:clear
```

## Current Optimizations Applied

✅ Vite build optimization (minification, compression)
✅ News pagination (12 items per page)
✅ HTTP client for reCAPTCHA (instead of file_get_contents)
✅ Asset chunking and optimization
✅ Production build configuration

## Next Steps

1. Optimize images manually or using tools
2. Run cache commands before production deployment
3. Monitor performance using Laravel Telescope (if installed)
4. Consider implementing Redis for caching
5. Set up proper HTTP caching headers
6. Consider using Laravel's HTTP/2 Server Push for critical assets

