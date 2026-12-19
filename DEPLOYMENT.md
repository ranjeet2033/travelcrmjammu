# Live Server Deployment Guide (`travelcrmjammu`)

## 1. Files to Upload to Live Server
Upload the entire project folder **except**:
- `.git/`
- `node_modules/`
- `.env` (use `.env.production.example` as `.env` on the live server)
- `storage/logs/*.log`
- `tests/` (optional; not needed in production)

Key project directories/files required on the server:
- `app/`
- `bootstrap/`
- `config/`
- `database/` (all migrations & seeders)
- `public/` (entry point `index.php`, `.htaccess`, `travelcrm/` assets)
- `resources/` (all Blade layouts, partials, and screens)
- `routes/` (`web.php`, `console.php`)
- `storage/` (must be writable)
- `vendor/` (or run `composer install --no-dev --optimize-autoloader` on server)
- `artisan`, `composer.json`, `composer.lock`, `.env.production.example`, `deploy.sh`

---

## 2. Configure `.env` on Live Server
1. Copy `.env.production.example` to `.env`:
   ```bash
   cp .env.production.example .env
   php artisan key:generate
   ```
2. Update `APP_URL`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, and `MAIL_*` values in `.env`.
3. Ensure `APP_ENV=production` and `APP_DEBUG=false`.

---

## 3. Web Server Root Configuration
### Option A: VPS (Nginx / Apache) — Recommended
Point your domain's **DocumentRoot** directly to `/path/to/travelcrmjammu/public`.

**Nginx Example:**
```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/travelcrmjammu/public;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Option B: Hostinger / Shared Hosting / cPanel (`public_html`)
A root [.htaccess](file:///c:/xampp/htdocs/travelcrmjammu/.htaccess) file is already included in the project root to:
1. Block direct web access to `.env`, `composer.json`, `artisan`, `storage/`, `app/`, `config/`, etc.
2. Forward all incoming requests from `public_html/` directly into `public/` without showing `/public` in the URL.

On **Hostinger hPanel**:
1. Upload the project files into `domains/yourdomain.com/public_html/` (keeping `.htaccess` and `public/.htaccess`).
2. Create a MySQL database in **Hostinger hPanel → Databases → Management** and update `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `APP_URL=https://yourdomain.com`).
3. Open **Hostinger SSH** (or File Manager + Terminal) and run:
   ```bash
   chmod +x deploy.sh && ./deploy.sh
   ```
4. Set PHP version to **8.2 or 8.3** in **Hostinger hPanel → Advanced → PHP Configuration**.

---

## 4. Run Deployment Commands
Run `./deploy.sh` (or execute manually):
```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
chmod -R 775 storage bootstrap/cache
```

---

## 5. Cron Job (for Automations & Scheduled Tasks)
Add this single cron entry on your server:
```cron
* * * * * cd /path/to/travelcrmjammu && php artisan schedule:run >> /dev/null 2>&1
```
