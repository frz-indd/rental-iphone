# iPhone Rental Platform

A modern Laravel-based iPhone rental platform with SSO authentication, admin product management, and modal-based booking confirmation.

## Features

✨ **User Features**
- SSO Authentication (Google & GitHub)
- Browse iPhone catalog with search
- Book iPhones with date selection
- Modal-based confirmation workflows
- View booking history and details
- User dashboard with statistics

🛡️ **Admin Features**
- Product management (Create, Read, Update, Delete)
- Admin dashboard with statistics
- Revenue tracking
- Booking management
- User role management

🔒 **Security**
- SSO-based authentication (no password storage)
- Role-based access control (RBAC)
- CSRF protection
- Booking authorization policies

## Technology Stack

- **Backend**: Laravel 10.x
- **Frontend**: Blade + Tailwind CSS
- **Database**: MySQL
- **Authentication**: Laravel Socialite (Google & GitHub OAuth)
- **UI**: Bootstrap 5 + Tailwind CSS

## Installation

### 1. Clone Repository
```bash
git clone <repository-url>
cd iphone-rental
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Configuration
Edit `.env` file with your database credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=iphone_rental
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Install Socialite for SSO
```bash
composer require laravel/socialite
```

### 6. Configure OAuth Providers

#### Google OAuth
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project
3. Enable Google+ API
4. Create OAuth 2.0 credentials (Authorized redirect URI: `http://localhost:8000/auth/google/callback`)
5. Add to `.env`:
```
GOOGLE_CLIENT_ID=your-client-id
GOOGLE_CLIENT_SECRET=your-client-secret
```

#### GitHub OAuth
1. Go to GitHub Settings > Developer settings > OAuth Apps
2. Create new OAuth App
3. Set Authorization callback URL: `http://localhost:8000/auth/github/callback`
4. Add to `.env`:
```
GITHUB_CLIENT_ID=your-client-id
GITHUB_CLIENT_SECRET=your-client-secret
```

### 7. Run Migrations
```bash
php artisan migrate
```

### 8. Create Admin User (Optional)
```bash
php artisan tinker
>>> $user = App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'role' => 'admin'
]);
```

### 9. Start Development Server
```bash
php artisan serve
npm run dev
```

Visit `http://localhost:8000`

## Usage

### User Flow
1. **Login**: Click "Login" button and choose Google or GitHub
2. **Browse**: Explore iPhones in the catalog with search
3. **Book**: Click "Book Now" on a product
4. **Confirm**: Fill dates and notes, then confirm with modal
5. **Track**: View bookings in "My Bookings" section

### Admin Flow
1. **Login**: SSO login with admin account
2. **Access Admin**: Click "Admin" in navigation
3. **Add Product**: Click "+ Add New Product"
4. **Manage**: Edit or delete products with confirmation modals
5. **Dashboard**: View statistics and bookings

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── SocialAuthController.php       # SSO authentication
│   │   ├── BookingController.php          # Booking management
│   │   ├── AdminProductController.php     # Product management
│   │   └── ...
│   ├── Middleware/
│   │   ├── AdminMiddleware.php            # Admin role check
│   │   └── ...
│   └── Kernel.php
├── Models/
│   ├── User.php                           # User model with SSO
│   ├── Booking.php                        # Booking model
│   └── Iphone.php                         # Product model
└── Policies/
    └── BookingPolicy.php                  # Authorization policies

resources/
├── views/
│   ├── booking/
│   │   ├── create.blade.php               # Booking form
│   │   ├── confirm.blade.php              # Modal confirmation
│   │   ├── show.blade.php                 # Booking details
│   │   └── index.blade.php                # Booking list
│   ├── admin/
│   │   ├── dashboard.blade.php            # Admin dashboard
│   │   └── products/
│   │       ├── index.blade.php            # Product list
│   │       ├── create.blade.php           # Create product
│   │       └── edit.blade.php             # Edit product
│   ├── auth/
│   │   └── login.blade.php                # SSO login page
│   ├── layouts/
│   │   └── app.blade.php                  # Main layout
│   ├── catalog.blade.php                  # Browse products
│   ├── product-detail.blade.php           # Product details
│   ├── dashboard.blade.php                # User dashboard
│   └── ...

routes/
├── web.php                                # All routes with auth groups
└── api.php

database/
├── migrations/
│   ├── *_create_users_table.php
│   ├── *_add_sso_fields_to_users_table.php
│   ├── *_create_iphones_table.php
│   ├── *_create_bookings_table.php
│   └── *_enhance_bookings_table.php
└── seeders/
```

## API Endpoints

### Authentication
- `GET /auth/{provider}` - Redirect to OAuth provider
- `GET /auth/{provider}/callback` - OAuth callback
- `POST /logout` - Logout user

### User Routes (Protected)
- `GET /dashboard` - User dashboard
- `GET /catalog` - Browse products
- `GET /iphone/{slug}` - Product details

### Booking Routes (Protected)
- `GET /iphone/{iphone}/book` - Booking form
- `POST /booking` - Create booking
- `GET /booking/{booking}/confirm` - Confirm booking
- `POST /booking/{booking}/confirm-action` - Process confirmation
- `GET /booking/{booking}` - Booking details
- `GET /bookings` - User bookings list

### Admin Routes (Protected + Admin Middleware)
- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/products` - Product list
- `GET /admin/products/create` - Create form
- `POST /admin/products` - Store product
- `GET /admin/products/{iphone}/edit` - Edit form
- `PUT /admin/products/{iphone}` - Update product
- `DELETE /admin/products/{iphone}` - Delete product

## Database Schema

### Users Table
```sql
- id (primary key)
- name
- email (unique)
- password (nullable for SSO)
- oauth_provider (nullable)
- oauth_id (nullable)
- role (user/admin)
- created_at
- updated_at
```

### iPhones Table
```sql
- id (primary key)
- name
- slug (unique)
- storage
- color
- condition
- battery_health
- price_day
- price_week
- price_month
- deposit
- stock
- thumbnail
- description
- created_at
- updated_at
```

### Bookings Table
```sql
- id (primary key)
- user_id (foreign key)
- iphone_id (foreign key)
- start_date
- end_date
- total
- status (pending/confirmed/active/completed/cancelled)
- payment_status (unpaid/pending/paid)
- confirmation_token
- notes (nullable)
- created_at
- updated_at
```

## Modal Confirmations

All critical actions use modal confirmations:

1. **Booking Confirmation**: User confirms before finalizing booking
2. **Product Deletion**: Admin confirms before deleting product
3. **Booking Cancellation**: User confirms cancellation

## Error Handling

- Authentication errors redirect to login
- Authorization errors return 403 Forbidden
- Validation errors display inline with form
- Database errors show user-friendly messages

## Troubleshooting

### "Socialite not found"
```bash
composer require laravel/socialite
```

### "OAuth credentials invalid"
- Check `.env` has correct credentials
- Verify OAuth app configuration
- Check redirect URIs match exactly

### "Database connection failed"
- Check `.env` database credentials
- Ensure MySQL is running
- Run `php artisan migrate`

### "Permission denied for admin"
- Ensure user has `role = 'admin'`
- Check `AdminMiddleware` is registered
- Verify policy authorization

## Support

For issues or questions:
1. Check logs in `storage/logs/`
2. Run `php artisan tinker` for debugging
3. Review `.env` configuration
4. Check database migrations completed

## License

MIT License - Free to use and modify
