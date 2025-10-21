# 🔐 Security Setup Guide - Admin Authentication & Database Security

## Overview

This guide covers the implementation of **admin authentication** and **secure database password configuration** for the DRBS Landing Page application.

---

## ✅ What Has Been Implemented

### 1. Admin Authentication System
- ✅ **Login/Logout functionality** with session management
- ✅ **Rate limiting** (5 login attempts per minute per IP)
- ✅ **Middleware protection** for all admin routes
- ✅ **Secure session handling** (httponly, secure, samesite cookies)
- ✅ **Password hashing** using bcrypt
- ✅ **CSRF protection** on all forms

### 2. Security Features
- ✅ **Admin middleware** (`admin.auth`) protecting all admin routes
- ✅ **Rate limiting** to prevent brute force attacks
- ✅ **Session regeneration** on login to prevent session fixation
- ✅ **Remember me** functionality (30 days)
- ✅ **Secure logout** with session invalidation

### 3. Database Security
- ✅ **Password placeholders** in all `.env` example files
- ✅ **No hardcoded credentials** in version control
- ✅ **Environment-based configuration** for all sensitive data

---

## 🚀 Deployment Setup Instructions

### Step 1: Generate Secure Passwords

Generate strong passwords for your deployment. Use PowerShell:

```powershell
# Generate a 32-character secure password
Add-Type -AssemblyName System.Web
[System.Web.Security.Membership]::GeneratePassword(32,10)
```

Run this **3 times** to generate:
1. Database password (`DB_PASSWORD`)
2. MySQL root password (`MYSQL_ROOT_PASSWORD`)
3. Admin user password (`ADMIN_PASSWORD`)

**Example output:**
```
k8#mP2@xL9!vN4&qR7$wT1^yU5*zB3
```

### Step 2: Configure Environment Variables

Edit your `.env` file (create from `.env.docker.example` if using Docker):

```bash
# Copy the example file
cp .env.docker.example .env

# Edit with your secure passwords
notepad .env  # Windows
# or
nano .env     # Linux/Mac
```

**Required variables to set:**

```env
# Application
APP_KEY=                                    # Will be generated in Step 4
APP_ENV=production
APP_DEBUG=false
APP_URL=https://drbs.theonedesk.site

# Database (use your generated password #1)
DB_PASSWORD=YOUR_SECURE_DB_PASSWORD_HERE

# Admin Credentials
ADMIN_NAME="DRBS Administrator"
ADMIN_EMAIL=admin@drbs.local               # Change to your email
ADMIN_PASSWORD=YOUR_SECURE_ADMIN_PASSWORD_HERE

# Cloudflare Tunnel Token
CLOUDFLARE_TUNNEL_TOKEN=your_tunnel_token_here
```

**For Docker deployment, also create a root `.env` file:**

```env
# Root .env for docker-compose.yml
DB_PASSWORD=YOUR_SECURE_DB_PASSWORD_HERE
MYSQL_ROOT_PASSWORD=YOUR_SECURE_ROOT_PASSWORD_HERE
CLOUDFLARE_TUNNEL_TOKEN=your_tunnel_token_here
```

### Step 3: Build and Start Docker Containers

```powershell
# Using the deployment script
.\docker-deploy.ps1 -Build -Start

# Or manually
docker-compose build --no-cache
docker-compose up -d
```

### Step 4: Initialize Laravel Application

```bash
# 1. Generate application key
docker-compose exec app php artisan key:generate

# 2. Run database migrations
docker-compose exec app php artisan migrate --force

# 3. Seed admin user
docker-compose exec app php artisan db:seed --class=AdminUserSeeder

# 4. Cache configuration
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache

# 5. Set permissions
docker-compose exec app chown -R www-data:www-data /var/www/html/storage
docker-compose exec app chmod -R 755 /var/www/html/storage
```

### Step 5: Verify Admin Access

1. **Access admin login:**
   - URL: `https://drbs.theonedesk.site/admin/login`
   - Or: `http://localhost:8080/admin/login` (if ports exposed)

2. **Login with credentials:**
   - Email: The email you set in `ADMIN_EMAIL`
   - Password: The password you set in `ADMIN_PASSWORD`

3. **Test protected routes:**
   - Try accessing `/admin` without logging in → Should redirect to login
   - After login → Should access dashboard successfully

---

## 🔒 Security Best Practices

### Password Requirements

**Minimum Requirements:**
- ✅ At least **32 characters** long
- ✅ Mix of uppercase, lowercase, numbers, and symbols
- ✅ Unique for each credential (DB, root, admin)
- ✅ Never reuse passwords from other systems

**Good Example:**
```
k8#mP2@xL9!vN4&qR7$wT1^yU5*zB3&cD6
```

**Bad Examples:**
```
password123          ❌ Too simple
Pa$$w*rd@DanDrev029 ❌ Default password (NEVER USE)
admin123             ❌ Too short and predictable
```

### Credential Storage

1. **Use a password manager:**
   - 1Password
   - Bitwarden
   - LastPass
   - KeePass

2. **Never commit credentials:**
   - `.env` is in `.gitignore`
   - Never commit actual passwords to git
   - Use placeholders in example files

3. **Rotate passwords regularly:**
   - Change passwords every 90 days
   - Immediately if compromised
   - After team member changes

### Admin Email Configuration

**Recommended:**
```env
ADMIN_EMAIL=admin@yourdomain.com
```

**Not Recommended:**
```env
ADMIN_EMAIL=admin@drbs.local     # Only for testing
ADMIN_EMAIL=admin@gmail.com      # Use your domain
```

---

## 🛡️ Security Features Explained

### 1. Rate Limiting

**Protection:** Prevents brute force attacks

**Configuration:**
- 5 login attempts per minute per IP
- Automatic lockout with countdown
- Clears on successful login

**Code location:** `app/Http/Controllers/Admin/AuthController.php`

### 2. Session Security

**Features:**
- `httponly` cookies (prevents XSS)
- `secure` flag (HTTPS only)
- `samesite=strict` (prevents CSRF)
- Session regeneration on login

**Configuration:** `.env` and `docker/php/local.ini`

### 3. Middleware Protection

**All admin routes protected:**
```php
Route::middleware(['admin.auth'])->group(function () {
    // All admin routes here
});
```

**Unauthenticated users:**
- Redirected to login page
- Session preserved for redirect after login

### 4. Password Hashing

**Algorithm:** bcrypt (Laravel default)
- Automatic salting
- Cost factor: 10 (configurable)
- One-way hashing (cannot be decrypted)

---

## 🔧 Troubleshooting

### Issue: "ADMIN_PASSWORD not set in .env file"

**Solution:**
```bash
# Add to your .env file
ADMIN_PASSWORD=your_secure_password_here

# Run seeder again
docker-compose exec app php artisan db:seed --class=AdminUserSeeder
```

### Issue: "Too many login attempts"

**Solution:**
```bash
# Wait 60 seconds, or clear rate limiter cache
docker-compose exec app php artisan cache:clear
```

### Issue: Admin user already exists

**Solution:**
```bash
# Delete existing admin and recreate
docker-compose exec app php artisan tinker
>>> User::where('email', 'admin@drbs.local')->delete();
>>> exit

# Run seeder again
docker-compose exec app php artisan db:seed --class=AdminUserSeeder
```

### Issue: Redirected to login after logging in

**Solution:**
```bash
# Clear all caches
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan route:clear
docker-compose exec app php artisan view:clear

# Restart containers
docker-compose restart
```

### Issue: Session not persisting

**Solution:**
```bash
# Check session driver
docker-compose exec app php artisan config:show session

# Ensure storage is writable
docker-compose exec app chmod -R 755 storage/framework/sessions
docker-compose exec app chown -R www-data:www-data storage/framework/sessions
```

---

## 📋 Post-Deployment Checklist

- [ ] Strong passwords generated (32+ characters)
- [ ] `.env` file created with all credentials
- [ ] `APP_KEY` generated
- [ ] Database migrations run successfully
- [ ] Admin user seeded successfully
- [ ] Can login to `/admin/login`
- [ ] Cannot access `/admin` without login
- [ ] Logout works correctly
- [ ] Rate limiting tested (try 6 failed logins)
- [ ] Passwords stored in password manager
- [ ] `.env` file NOT committed to git
- [ ] Default passwords removed from all files
- [ ] Admin email changed from `admin@drbs.local`
- [ ] Session cookies are secure (check browser dev tools)
- [ ] HTTPS enforced via Cloudflare

---

## 🔐 Additional Security Recommendations

### 1. Enable Two-Factor Authentication (Future Enhancement)

Consider implementing 2FA using:
- Laravel Fortify
- Google Authenticator
- Authy

### 2. IP Whitelisting (Optional)

Restrict admin access to specific IPs:

```php
// In AdminAuth middleware
$allowedIps = ['1.2.3.4', '5.6.7.8'];
if (!in_array($request->ip(), $allowedIps)) {
    abort(403, 'Access denied from your IP');
}
```

### 3. Audit Logging

Log all admin actions:
```bash
# Install package
composer require spatie/laravel-activitylog

# Track admin activities
```

### 4. Regular Security Updates

```bash
# Update dependencies monthly
docker-compose exec app composer update

# Rebuild containers
docker-compose build --no-cache
docker-compose up -d
```

---

## 📞 Support

If you encounter issues:

1. **Check logs:**
   ```bash
   docker-compose logs -f app
   docker-compose exec app tail -f storage/logs/laravel.log
   ```

2. **Verify environment:**
   ```bash
   docker-compose exec app php artisan config:show
   docker-compose exec app php artisan env
   ```

3. **Test database connection:**
   ```bash
   docker-compose exec app php artisan tinker
   >>> DB::connection()->getPdo();
   ```

---

## 🎯 Quick Reference

### Admin URLs
- **Login:** `/admin/login`
- **Dashboard:** `/admin` or `/admin/dashboard`
- **Tickets:** `/admin/tickets`
- **Registrations:** `/admin/registrations`

### Important Commands

```bash
# Create admin user
docker-compose exec app php artisan db:seed --class=AdminUserSeeder

# Reset admin password (via tinker)
docker-compose exec app php artisan tinker
>>> $user = User::where('email', 'admin@drbs.local')->first();
>>> $user->password = Hash::make('new_password_here');
>>> $user->save();

# Clear all caches
docker-compose exec app php artisan optimize:clear

# View routes
docker-compose exec app php artisan route:list | grep admin
```

---

**✅ Security Implementation Complete!**

Your admin panel is now protected with:
- ✅ Authentication required for all admin routes
- ✅ Rate limiting against brute force
- ✅ Secure session management
- ✅ Password hashing
- ✅ CSRF protection
- ✅ No default passwords in codebase

**Remember:** Keep your credentials secure and rotate them regularly!
