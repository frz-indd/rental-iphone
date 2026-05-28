# Quick Installation Guide

## Step 1: Install Laravel Socialite

The project requires Laravel Socialite for SSO authentication. Install it with:

```bash
composer require laravel/socialite
```

## Step 2: Add OAuth Providers to config/services.php

Add this to your `config/services.php`:

```php
'google' => [
    'client_id' => env('GOOGLE_CLIENT_ID'),
    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
    'redirect' => env('APP_URL') . '/auth/google/callback',
],

'github' => [
    'client_id' => env('GITHUB_CLIENT_ID'),
    'client_secret' => env('GITHUB_CLIENT_SECRET'),
    'redirect' => env('APP_URL') . '/auth/github/callback',
],
```

## Step 3: Update .env with OAuth Credentials

Add to your `.env` file:

```env
GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret

GITHUB_CLIENT_ID=your-github-client-id
GITHUB_CLIENT_SECRET=your-github-client-secret
```

## Step 4: Run All Necessary Commands

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Generate app key (if not already done)
php artisan key:generate

# Run database migrations
php artisan migrate

# Build frontend assets
npm run dev
```

## Step 5: Get OAuth Credentials

### Google OAuth Setup:
1. Go to https://console.cloud.google.com/
2. Create a new project
3. Enable "Google+ API"
4. Go to "Credentials"
5. Click "Create Credentials" > "OAuth client ID"
6. Choose "Web application"
7. Add authorized redirect URI: `http://localhost:8000/auth/google/callback`
8. Copy Client ID and Client Secret

### GitHub OAuth Setup:
1. Go to GitHub Settings > Developer settings > OAuth Apps
2. Click "New OAuth App"
3. Fill in the form:
   - Application name: iPhone Rental
   - Homepage URL: http://localhost:8000
   - Authorization callback URL: http://localhost:8000/auth/github/callback
4. Copy Client ID and Client Secret

## Step 6: Start Development Server

```bash
# Terminal 1: Start Laravel server
php artisan serve

# Terminal 2: Start Vite dev server (for hot reload)
npm run dev
```

Visit: http://localhost:8000

## Step 7: Create Admin User (Optional)

```bash
php artisan tinker

# Inside tinker:
>>> App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'oauth_provider' => 'manual',
    'oauth_id' => 'admin',
    'role' => 'admin'
])
```

## Troubleshooting

### "Class 'Laravel\Socialite\SocialiteServiceProvider' not found"
- Run: `composer require laravel/socialite`
- Run: `php artisan config:cache`

### "SQLSTATE[HY000]: General error: 1030 Got error"
- Check database connection in `.env`
- Ensure MySQL is running
- Try: `php artisan migrate:fresh`

### "OAuth credentials not recognized"
- Double-check `.env` file has correct credentials
- Ensure redirect URIs match exactly (including http/https)
- Try clearing config cache: `php artisan config:cache`

### "Storage disk not configured"
- Run: `php artisan storage:link`

## Features Ready to Use

✅ **User Authentication**
- SSO with Google and GitHub
- Automatic user creation on first login
- Role-based access (admin/user)

✅ **Booking System**
- Users can browse and book iPhones
- Modal confirmation for bookings
- Price calculation based on rental duration

✅ **Admin Panel**
- Product management (add/edit/delete)
- Admin dashboard with statistics
- Modal confirmations for destructive actions

✅ **Dashboard**
- User dashboard with booking stats
- Admin dashboard with revenue metrics

## Database Schema Automatically Created

- `users` - User accounts with SSO fields
- `iphones` - iPhone products catalog
- `bookings` - Rental bookings
- `personal_access_tokens` - For API (Laravel Sanctum)

All migrations are in `database/migrations/`

## File Organization

```
app/Http/Controllers/
├── SocialAuthController.php       ← SSO handling
├── BookingController.php          ← Booking system
├── AdminProductController.php     ← Product management
└── CatalogController.php

resources/views/
├── auth/login.blade.php           ← SSO login
├── booking/                       ← Booking pages
├── admin/products/                ← Product management
└── layouts/app.blade.php          ← Main layout

routes/web.php                     ← All routes configured
```

## Testing the System

1. **Login Flow**
   - Click "Login" button
   - Choose Google or GitHub
   - Should redirect back and create account

2. **Booking Flow**
   - Browse catalog
   - Click product
   - Click "Book Now"
   - Select dates
   - Click "Continue to Confirmation"
   - Modal appears with confirmation
   - Click "Confirm Booking"

3. **Admin Flow**
   - Login as admin
   - Click "Admin" in navbar
   - Add/Edit/Delete products
   - Deletion shows modal confirmation

## Production Deployment

Before deploying to production:

1. Update `.env` with production values
2. Run `php artisan migrate --force`
3. Run `npm run build` (not `npm run dev`)
4. Set up HTTPS (required for OAuth)
5. Configure storage for product images
6. Set up proper backups

## Support Files

- `SETUP_GUIDE.md` - Comprehensive setup documentation
- `routes/web.php` - All configured routes
- `app/Http/Controllers/` - All business logic
