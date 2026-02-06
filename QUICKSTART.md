# First Click - Quick Start Guide

Get your hotel booking system up and running in minutes!

## Prerequisites

Make sure you have these installed:
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- SQLite (or MySQL/PostgreSQL)

## Quick Setup (Windows)

Simply run the setup script:

```bash
setup.bat
```

This will automatically:
1. Install all dependencies
2. Configure your environment
3. Set up the database
4. Seed sample data
5. Build frontend assets

## Manual Setup

If you prefer to set up manually:

```bash
# Install dependencies
composer install
npm install

# Configure environment
copy .env.example .env
php artisan key:generate

# Setup database
php artisan migrate
php artisan db:seed

# Build assets
npm run build

# Create storage link
php artisan storage:link
```

## Start the Application

```bash
php artisan serve
```

Visit: http://localhost:8000

## Default Login Credentials

### Admin Account
- Email: `admin@firstclick.com`
- Password: `password`

### User Account
- Email: `user@firstclick.com`
- Password: `password`

## What's Included

After setup, you'll have:
- ✅ 6 sample hotel rooms
- ✅ 2 sample bookings
- ✅ Admin and user accounts
- ✅ Fully functional booking system

## Next Steps

### As Admin
1. Login with admin credentials
2. Go to Admin Dashboard
3. Manage rooms and bookings
4. Approve/reject booking requests

### As User
1. Login with user credentials
2. Browse available rooms
3. Make a booking
4. View your booking history

## Development Mode

For development with hot reload:

```bash
npm run dev
```

Then in another terminal:

```bash
php artisan serve
```

## Troubleshooting

### Database Issues
If you encounter database errors:
```bash
php artisan migrate:fresh --seed
```

### Permission Issues
Make sure these directories are writable:
- storage/
- bootstrap/cache/

### Asset Issues
If styles aren't loading:
```bash
npm run build
php artisan optimize:clear
```

## Features Overview

### User Features
- Room browsing and search
- Detailed room information
- Booking creation with date selection
- Booking management
- Booking cancellation
- Personal dashboard

### Admin Features
- Room management (Create, Read, Update, Delete)
- Booking oversight
- Booking approval/rejection
- Statistics dashboard
- User management

## Support

For issues or questions, check the main README.md or open an issue on the repository.

---

**First Click** - Your perfect stay is just one click away! 🏨
