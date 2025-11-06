# Flight Admin Panel

Laravel-based admin dashboard for managing the  flight booking system.

## 🚀 Overview

Admin panel built with Laravel framework for managing bookings, users, and system configuration. Provides a web-based interface for administrators to oversee the flight booking platform.

## ✨ Features

### Admin Features
- 👨‍💼 **Dashboard**: Overview of bookings and statistics
- 📦 **Booking Management**: View, confirm, and cancel bookings
- 👥 **User Management**: Manage user accounts
- 🔍 **Search & Filter**: Search bookings and users
- 📊 **Reports**: View booking statistics and reports
- 🔐 **Secure Authentication**: Admin login with session management

### Technical Features
- Laravel framework
- Blade templating
- Session-based authentication
- Database integration
- Responsive design

## 🛠️ Tech Stack

- **Laravel** - PHP framework
- **PHP 8.2+** - Programming language
- **MySQL** - Database
- **Bootstrap** - CSS framework
- **Blade** - Templating engine

## 📋 Prerequisites

- PHP (v8.2 or higher)
- Composer
- MySQL (v8.0 or higher)
- Node.js and npm (for asset compilation)

## 🚀 Installation

### 1. Install Dependencies

```bash
composer install
npm install
```

### 2. Environment Configuration

Copy the environment file:
```bash
cp .env.example .env
```

Update `.env` with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=airticket
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Generate Application Key

```bash
php artisan key:generate
```

### 4. Run Migrations

```bash
php artisan migrate
```

### 5. Seed Admin User

```bash
php artisan db:seed --class=AdminUserSeeder
```

Default admin credentials:
- **Email**: admin@ticketokay.com
- **Password**: admin123

### 6. Start Development Server

```bash
php artisan serve
```

The admin panel will be available at `http://localhost:8000`

## 📁 Project Structure

```
admin/
├── app/
│   ├── Http/
│   │   ├── Controllers/    # Controller classes
│   │   └── Middleware/     # Middleware classes
│   ├── Models/             # Eloquent models
│   └── Providers/          # Service providers
├── config/                 # Configuration files
├── database/
│   ├── migrations/         # Database migrations
│   └── seeders/           # Database seeders
├── public/                 # Public assets
├── resources/
│   ├── views/             # Blade templates
│   │   └── admin/         # Admin views
│   ├── css/               # CSS files
│   └── js/                # JavaScript files
├── routes/
│   └── web.php            # Web routes
├── storage/               # Storage directory
└── vendor/                # Composer dependencies
```

## 🎯 Key Features

### Admin Dashboard
- Overview of total bookings
- Recent bookings list
- Statistics and charts
- Quick actions

### Booking Management
- View all bookings
- Filter by status (Pending, Confirmed, Cancelled)
- View booking details
- Confirm bookings
- Cancel bookings
- Search bookings

### User Management
- View all users
- User details
- User type management (B2B, B2C, Admin)
- User search and filter

## 🔐 Authentication

### Admin Login
Access the admin panel at `/admin/login`

Default credentials:
- Email: `admin@ticketokay.com`
- Password: `admin123`

### Session Management
- Sessions are stored in the database
- Session timeout: 2 hours (configurable)
- Secure password hashing with bcrypt

## 🗄️ Database

The admin panel uses the same database as the backend API (`airticket`).

### Tables Used
- `users` - User accounts
- `bookings` - Flight bookings
- `flights` - Flight information
- `sessions` - Laravel sessions

## 🧪 Testing

### Run Tests
```bash
php artisan test
```

### Feature Tests
```bash
php artisan test --testsuite=Feature
```

## 🐛 Troubleshooting

### Common Issues

**Composer Install Errors**
```bash
# Clear cache and reinstall
composer clear-cache
composer install --no-cache
```

**Permission Errors**
```bash
# Set storage permissions
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

**Database Connection Error**
- Verify MySQL is running
- Check `.env` database credentials
- Ensure database exists

**Session Errors**
```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

## 📦 Dependencies

### PHP Dependencies (Composer)
- `laravel/framework` - Laravel framework
- Other Laravel dependencies

### JavaScript Dependencies (npm)
- Laravel Mix/Vite dependencies

## 🚀 Deployment

### Production Build
```bash
# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Build assets
npm run build
```

### Environment Setup
1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Generate application key
4. Run migrations
5. Set proper file permissions

## 📝 Configuration

### Key Configuration Files

**config/app.php**
- Application name
- Timezone
- Locale

**config/database.php**
- Database connections
- Connection settings

**config/auth.php**
- Authentication guards
- Password reset settings

## 🔗 Routes

### Admin Routes
- `/admin/login` - Admin login page
- `/admin/dashboard` - Admin dashboard
- `/admin/bookings` - Bookings management
- `/admin/users` - User management



## 🔗 Related Documentation

- [Laravel Documentation](https://laravel.com/docs)
- [Blade Templates](https://laravel.com/docs/blade)
- [Database Structure](../DATABASE_STRUCTURE.md)

