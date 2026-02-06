# First Click - Deployment Guide

This guide covers deploying First Click Hotel Booking System to production.

## Pre-Deployment Checklist

- [ ] All features tested locally
- [ ] Database backup created
- [ ] Environment variables configured
- [ ] SSL certificate ready
- [ ] Domain name configured
- [ ] Server requirements met

## Server Requirements

### Minimum Requirements
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- Web server (Apache/Nginx)
- Database (MySQL/PostgreSQL/SQLite)
- SSL certificate

### PHP Extensions Required
- BCMath
- Ctype
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PDO
- Tokenizer
- XML

## Deployment Methods

### Method 1: Shared Hosting

1. **Build assets locally**
   ```bash
   npm run build
   ```

2. **Upload files via FTP/SFTP**
   - Upload all files except:
     - node_modules/
     - .git/
     - .env (create on server)

3. **Configure on server**
   ```bash
   composer install --optimize-autoloader --no-dev
   php artisan key:generate
   php artisan migrate --force
   php artisan storage:link
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

4. **Set permissions**
   ```bash
   chmod -R 755 storage bootstrap/cache
   ```

### Method 2: VPS/Cloud Server (Ubuntu)

1. **Update system**
   ```bash
   sudo apt update && sudo apt upgrade -y
   ```

2. **Install dependencies**
   ```bash
   sudo apt install php8.2 php8.2-fpm php8.2-mysql php8.2-xml php8.2-mbstring php8.2-curl php8.2-zip nginx mysql-server -y
   ```

3. **Install Composer**
   ```bash
   curl -sS https://getcomposer.org/installer | php
   sudo mv composer.phar /usr/local/bin/composer
   ```

4. **Install Node.js**
   ```bash
   curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
   sudo apt install -y nodejs
   ```

5. **Clone repository**
   ```bash
   cd /var/www
   git clone <your-repo-url> firstclick
   cd firstclick
   ```

6. **Install dependencies**
   ```bash
   composer install --optimize-autoloader --no-dev
   npm install
   npm run build
   ```

7. **Configure environment**
   ```bash
   cp .env.example .env
   nano .env
   ```

   Update these values:
   ```env
   APP_NAME="First Click"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yourdomain.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=firstclick
   DB_USERNAME=your_db_user
   DB_PASSWORD=your_db_password
   ```

8. **Setup application**
   ```bash
   php artisan key:generate
   php artisan migrate --force
   php artisan db:seed
   php artisan storage:link
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

9. **Set permissions**
   ```bash
   sudo chown -R www-data:www-data /var/www/firstclick
   sudo chmod -R 755 /var/www/firstclick
   sudo chmod -R 775 /var/www/firstclick/storage
   sudo chmod -R 775 /var/www/firstclick/bootstrap/cache
   ```

10. **Configure Nginx**
    ```bash
    sudo nano /etc/nginx/sites-available/firstclick
    ```

    Add this configuration:
    ```nginx
    server {
        listen 80;
        server_name yourdomain.com www.yourdomain.com;
        root /var/www/firstclick/public;

        add_header X-Frame-Options "SAMEORIGIN";
        add_header X-Content-Type-Options "nosniff";

        index index.php;

        charset utf-8;

        location / {
            try_files $uri $uri/ /index.php?$query_string;
        }

        location = /favicon.ico { access_log off; log_not_found off; }
        location = /robots.txt  { access_log off; log_not_found off; }

        error_page 404 /index.php;

        location ~ \.php$ {
            fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
            fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
            include fastcgi_params;
        }

        location ~ /\.(?!well-known).* {
            deny all;
        }
    }
    ```

11. **Enable site**
    ```bash
    sudo ln -s /etc/nginx/sites-available/firstclick /etc/nginx/sites-enabled/
    sudo nginx -t
    sudo systemctl restart nginx
    ```

12. **Install SSL (Let's Encrypt)**
    ```bash
    sudo apt install certbot python3-certbot-nginx -y
    sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
    ```

### Method 3: Docker (Coming Soon)

## Environment Configuration

### Production .env Settings

```env
APP_NAME="First Click"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=firstclick_prod
DB_USERNAME=prod_user
DB_PASSWORD=strong_password_here

SESSION_DRIVER=database
SESSION_LIFETIME=120

CACHE_STORE=database
QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS="noreply@firstclick.com"
MAIL_FROM_NAME="${APP_NAME}"
```

## Database Setup

### MySQL
```sql
CREATE DATABASE firstclick_prod CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'prod_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON firstclick_prod.* TO 'prod_user'@'localhost';
FLUSH PRIVILEGES;
```

## Post-Deployment

### 1. Verify Installation
- [ ] Visit your domain
- [ ] Test login functionality
- [ ] Test booking creation
- [ ] Test admin features
- [ ] Check all pages load

### 2. Security Hardening
- [ ] Change all default passwords
- [ ] Enable firewall
- [ ] Configure fail2ban
- [ ] Set up regular backups
- [ ] Enable rate limiting
- [ ] Configure CORS if needed

### 3. Performance Optimization
```bash
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 4. Monitoring Setup
- [ ] Configure error logging
- [ ] Set up uptime monitoring
- [ ] Enable performance monitoring
- [ ] Configure backup automation

## Backup Strategy

### Database Backup
```bash
# Create backup script
nano /home/backup-db.sh
```

```bash
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u prod_user -p'password' firstclick_prod > /backups/db_$DATE.sql
find /backups -name "db_*.sql" -mtime +7 -delete
```

### File Backup
```bash
tar -czf /backups/files_$(date +%Y%m%d).tar.gz /var/www/firstclick
```

### Automated Backups (Cron)
```bash
crontab -e
```

Add:
```
0 2 * * * /home/backup-db.sh
0 3 * * 0 tar -czf /backups/files_$(date +%Y%m%d).tar.gz /var/www/firstclick
```

## Maintenance Mode

### Enable maintenance mode
```bash
php artisan down --secret="your-secret-token"
```

Access site during maintenance:
```
https://yourdomain.com/your-secret-token
```

### Disable maintenance mode
```bash
php artisan up
```

## Troubleshooting

### Clear all caches
```bash
php artisan optimize:clear
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Check logs
```bash
tail -f storage/logs/laravel.log
```

### Restart services
```bash
sudo systemctl restart nginx
sudo systemctl restart php8.2-fpm
```

## Scaling Considerations

### For High Traffic
- Use Redis for caching and sessions
- Enable queue workers
- Use CDN for static assets
- Implement load balancing
- Use database read replicas

### Queue Workers
```bash
php artisan queue:work --daemon
```

Set up supervisor for queue workers:
```bash
sudo apt install supervisor
sudo nano /etc/supervisor/conf.d/firstclick-worker.conf
```

## Support

For deployment issues:
1. Check server logs
2. Review Laravel logs
3. Verify file permissions
4. Check database connection
5. Consult documentation

---

**Congratulations on deploying First Click!** 🚀

Your hotel booking system is now live and ready to serve customers.
