# First Click - Setup Checklist

Use this checklist to ensure your First Click installation is complete and working properly.

## Pre-Installation Requirements

- [ ] PHP 8.2 or higher installed
- [ ] Composer installed
- [ ] Node.js and NPM installed
- [ ] SQLite support enabled (or MySQL/PostgreSQL configured)

## Installation Steps

### Automated Setup (Recommended)
- [ ] Run `setup.bat` script
- [ ] Wait for all steps to complete
- [ ] Verify no errors occurred

### Manual Setup (Alternative)
- [ ] Run `composer install`
- [ ] Run `npm install`
- [ ] Copy `.env.example` to `.env`
- [ ] Run `php artisan key:generate`
- [ ] Run `php artisan migrate`
- [ ] Run `php artisan db:seed`
- [ ] Run `php artisan storage:link`
- [ ] Run `npm run build`

## Post-Installation Verification

### Database
- [ ] Database file created (database/database.sqlite)
- [ ] All migrations ran successfully
- [ ] Sample data seeded (6 rooms, 2 bookings, 3 users)

### Files & Directories
- [ ] `.env` file exists and configured
- [ ] `storage/app/public` linked to `public/storage`
- [ ] `node_modules` directory exists
- [ ] `vendor` directory exists
- [ ] `public/build` directory exists (after build)

### Application
- [ ] Run `php artisan serve`
- [ ] Visit http://localhost:8000
- [ ] Welcome page loads with First Click branding
- [ ] No console errors in browser

### Authentication
- [ ] Click "Login" button
- [ ] Login page loads
- [ ] Login with: admin@firstclick.com / password
- [ ] Redirects to admin dashboard
- [ ] Logout works
- [ ] Login with: user@firstclick.com / password
- [ ] Redirects to user dashboard

### Admin Features
Login as admin and verify:
- [ ] Admin dashboard displays statistics
- [ ] Can view rooms list
- [ ] Can create new room
- [ ] Can edit existing room
- [ ] Can delete room
- [ ] Can view bookings list
- [ ] Can approve booking
- [ ] Can reject booking

### User Features
Login as user and verify:
- [ ] User dashboard shows bookings
- [ ] Can browse available rooms
- [ ] Can view room details
- [ ] Can create booking
- [ ] Booking appears in dashboard
- [ ] Can cancel booking
- [ ] Profile page accessible

### UI/UX
- [ ] All pages styled correctly
- [ ] Navigation works properly
- [ ] Forms validate input
- [ ] Success messages display
- [ ] Error messages display
- [ ] Responsive on mobile
- [ ] No broken images
- [ ] No missing styles

### Routes
Test these URLs work:
- [ ] `/` - Welcome page
- [ ] `/login` - Login page
- [ ] `/register` - Registration page
- [ ] `/user/dashboard` - User dashboard (auth required)
- [ ] `/user/rooms` - Browse rooms (auth required)
- [ ] `/admin/dashboard` - Admin dashboard (admin required)
- [ ] `/admin/rooms` - Manage rooms (admin required)
- [ ] `/admin/bookings` - Manage bookings (admin required)

## Common Issues & Solutions

### Issue: "Class not found" errors
**Solution**: Run `composer dump-autoload`

### Issue: Styles not loading
**Solution**: 
```bash
npm run build
php artisan optimize:clear
```

### Issue: Database errors
**Solution**: 
```bash
php artisan migrate:fresh --seed
```

### Issue: Permission errors
**Solution**: Ensure these directories are writable:
- storage/
- bootstrap/cache/

### Issue: 404 on routes
**Solution**: 
```bash
php artisan route:clear
php artisan config:clear
```

## Performance Optimization (Optional)

For production deployment:
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Set `APP_ENV=production` in `.env`

## Security Checklist (Production)

- [ ] Change default passwords
- [ ] Update `APP_KEY` in `.env`
- [ ] Set strong database credentials
- [ ] Enable HTTPS
- [ ] Configure CORS if needed
- [ ] Set up proper file permissions
- [ ] Enable rate limiting
- [ ] Configure session security

## Documentation Review

- [ ] Read README.md
- [ ] Review QUICKSTART.md
- [ ] Check CONTRIBUTING.md (if contributing)
- [ ] Review PROJECT-STATUS.md

## Final Verification

- [ ] All features working as expected
- [ ] No console errors
- [ ] No PHP errors in logs
- [ ] Application performs well
- [ ] Ready for development/deployment

## Support

If you encounter issues:
1. Check `storage/logs/laravel.log` for errors
2. Review this checklist again
3. Consult the documentation
4. Open an issue on the repository

---

**Congratulations!** 🎉 

If all items are checked, your First Click Hotel Booking System is ready to use!

**Next Steps**:
- Start customizing for your needs
- Add your own rooms and content
- Configure email settings
- Set up payment gateway (if needed)
- Deploy to production

Happy booking! 🏨
