# Developer Reference Card

## 🎯 Key Routes

### Authentication
```
GET  /auth/google              → Redirect to Google OAuth
GET  /auth/github              → Redirect to GitHub OAuth
GET  /auth/google/callback     → Google OAuth callback
GET  /auth/github/callback     → GitHub OAuth callback
POST /logout                   → Logout user
```

### Public Routes
```
GET  /                         → Home page
GET  /catalog                  → Product catalog
GET  /iphone/{slug}            → Product details
GET  /auth/login              → SSO login page
```

### User Routes (Requires auth())
```
GET  /dashboard                → User dashboard
GET  /iphone/{iphone}/book     → Booking form
POST /booking                  → Create booking
GET  /booking/{booking}/confirm      → Confirm booking
POST /booking/{booking}/confirm-action → Process confirmation
GET  /booking/{booking}        → Booking details
GET  /bookings                 → User bookings list
```

### Admin Routes (Requires auth() + admin role)
```
GET  /admin/dashboard          → Admin dashboard
GET  /admin/products           → Product list
GET  /admin/products/create    → Create product form
POST /admin/products           → Store product
GET  /admin/products/{iphone}/edit    → Edit product form
PUT  /admin/products/{iphone}  → Update product
DELETE /admin/products/{iphone}       → Delete product
```

---

## 🔐 Authentication

### Login User (in controller)
```php
Auth::login($user, remember: true);
```

### Check if Authenticated
```php
if (auth()->check()) {
    // User is logged in
}
```

### Check if Admin
```php
if (auth()->user()->isAdmin()) {
    // User is admin
}
```

### Get Current User
```php
auth()->user()          // User object
auth()->id()            // User ID
auth()->user()->name    // User name
```

### Logout
```php
Auth::logout();
```

---

## 📊 Models & Relationships

### User Model
```php
User::find($id)
User::where('oauth_provider', 'google')->get()
user->bookings()           // User's bookings
user->isAdmin()            // Check if admin
```

### Iphone Model
```php
Iphone::find($id)
Iphone::where('slug', $slug)->first()
iphone->bookings()         // All bookings for iPhone
iphone->stock              // Available stock
```

### Booking Model
```php
Booking::find($id)
Booking::where('user_id', $userId)->get()
booking->user              // Related user
booking->iphone            // Related iPhone
booking->status            // pending/confirmed/active/completed
booking->payment_status    // unpaid/pending/paid
```

---

## 🛡️ Authorization

### Check Booking Policy
```php
// In controller
$this->authorize('view', $booking);
$this->authorize('update', $booking);
$this->authorize('delete', $booking);

// In blade
@can('view', $booking)
    <!-- Show content -->
@endcan
```

### Admin Middleware
```php
// In routes
Route::middleware('admin')->group(function () {
    // Admin only routes
});
```

---

## 📝 Validation

### Booking Validation
```php
$request->validate([
    'iphone_id' => 'required|exists:iphones,id',
    'start_date' => 'required|date|after_or_equal:today',
    'end_date' => 'required|date|after:start_date',
    'notes' => 'nullable|string',
]);
```

### Product Validation
```php
$request->validate([
    'name' => 'required|string|max:255',
    'price_day' => 'required|numeric|min:0',
    'stock' => 'required|integer|min:1',
    'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
]);
```

---

## 🎨 Blade Template Helpers

### Check Authentication
```blade
@auth
    <!-- User is logged in -->
@endauth

@guest
    <!-- User is not logged in -->
@endguest
```

### Check Role
```blade
@if(auth()->check() && auth()->user()->isAdmin())
    <!-- Admin only content -->
@endif
```

### Loop Through Items
```blade
@foreach($bookings as $booking)
    {{ $booking->status }}
@endforeach

@if($bookings->isEmpty())
    <p>No bookings</p>
@endif
```

### Display Errors
```blade
@if($errors->any())
    @foreach($errors->all() as $error)
        {{ $error }}
    @endforeach
@endif

@error('iphone_id')
    <p>{{ $message }}</p>
@enderror
```

### Old Input
```blade
<input value="{{ old('name') }}">
```

---

## 📋 Common Tasks

### Add New Feature
1. Create migration: `php artisan make:migration`
2. Create model: `php artisan make:model`
3. Create controller: `php artisan make:controller`
4. Add routes in `routes/web.php`
5. Create views in `resources/views/`

### Create Admin Resource
1. Add route with `admin` middleware
2. Check `auth()->user()->isAdmin()` if needed
3. Add admin link to navigation

### Add New OAuth Provider
1. Add config to `config/services.php`
2. Add to redirect method in `SocialAuthController`
3. Add to `findOrCreateUser` method

### Handle File Upload
```php
if ($request->hasFile('thumbnail')) {
    $path = $request->file('thumbnail')->store('iphones', 'public');
    $data['thumbnail'] = $path;
}
```

### Create Redirect Response
```php
return redirect()->route('booking.show', $booking)
    ->with('success', 'Booking created!');

return redirect('/dashboard')
    ->with('error', 'Something went wrong!');
```

---

## 🐛 Debugging

### Log Messages
```php
\Log::info('Message', ['data' => $variable]);
\Log::error('Error occurred', ['exception' => $e]);
```

### Dump & Die
```php
dd($variable);  // Dump and die
dump($variable); // Just dump
```

### Tinker
```bash
php artisan tinker

>>> App\Models\User::count()
>>> App\Models\Booking::where('status', 'pending')->get()
>>> $user = App\Models\User::first()
>>> $user->bookings
```

### Query Logging
```php
\DB::listen(function($query) {
    \Log::info($query->sql);
});
```

---

## 📦 File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── SocialAuthController.php
│   │   ├── BookingController.php
│   │   └── AdminProductController.php
│   ├── Middleware/
│   │   └── AdminMiddleware.php
│   └── Kernel.php
├── Models/
│   ├── User.php
│   ├── Booking.php
│   └── Iphone.php
├── Policies/
│   └── BookingPolicy.php

resources/views/
├── auth/
├── booking/
├── admin/
├── layouts/
└── (other views)

routes/
├── web.php
└── api.php

database/
├── migrations/
└── seeders/

config/
└── services.php
```

---

## 🔧 Environment Variables

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=iphone_rental
DB_USERNAME=root
DB_PASSWORD=

GOOGLE_CLIENT_ID=xxx
GOOGLE_CLIENT_SECRET=xxx

GITHUB_CLIENT_ID=xxx
GITHUB_CLIENT_SECRET=xxx
```

---

## 🎯 Quick Command Reference

```bash
# Laravel Commands
php artisan serve                  # Start dev server
php artisan migrate               # Run migrations
php artisan tinker                # Interactive shell
php artisan make:controller       # Create controller
php artisan make:model            # Create model
php artisan make:migration        # Create migration
php artisan storage:link          # Link storage

# NPM Commands
npm run dev                        # Start Vite dev
npm run build                      # Build for production
npm install                        # Install dependencies

# Composer Commands
composer install                   # Install dependencies
composer require package          # Install package
composer update                    # Update packages
```

---

## 💡 Tips & Tricks

### Use Route Names
```php
route('booking.show', $booking)    // Instead of hardcoding URL
route('admin.products.index')      // Type-safe routes
```

### Form Requests for Validation
```php
// Create: php artisan make:request StoreBookingRequest
// Use: public function store(StoreBookingRequest $request)
```

### Eager Load Relationships
```php
// Avoid N+1 queries
Booking::with('user', 'iphone')->get()
```

### Use Collections
```php
$bookings->map(fn($b) => $b->total)->sum()
$bookings->filter(fn($b) => $b->status === 'confirmed')
$bookings->pluck('iphone_id')
```

---

## 📌 Important Files to Know

| File | Purpose |
|------|---------|
| `routes/web.php` | All routes |
| `app/Http/Kernel.php` | Middleware setup |
| `config/services.php` | OAuth config |
| `database/migrations/` | Database changes |
| `resources/views/layouts/app.blade.php` | Main layout |
| `.env` | Environment variables |

---

Good luck with development! 🚀
