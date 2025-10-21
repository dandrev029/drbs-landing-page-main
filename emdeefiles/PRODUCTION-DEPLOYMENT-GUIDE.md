# 🚀 Production Deployment Guide - DRBS Landing Page

**Generated:** Oct 21, 2025  
**Admin Email:** therandombytesolution@gmail.com  
**Environment:** Production (Cloudflare Tunnel)

---

## 🔐 Your Secure Credentials

I've generated **cryptographically secure passwords** for your production deployment:

### Generated Files:
1. **`.env.secure.production`** - Laravel application environment file
2. **`.env.docker-compose.production`** - Docker Compose environment file

### Passwords Generated:
- ✅ **Database Password:** 32 characters, high entropy
- ✅ **MySQL Root Password:** 32 characters, different from DB password
- ✅ **Admin Password:** 32 characters, secure for admin panel

---

## 📋 Pre-Deployment Checklist

Before you start, ensure you have:
- [ ] Docker Desktop installed and running
- [ ] Cloudflare Tunnel token (already in files)
- [ ] Access to the server/machine where you'll deploy
- [ ] Password manager ready (to store credentials)

---

## 🚀 Step-by-Step Deployment

### Step 1: Prepare Environment Files

```powershell
# Navigate to project directory
cd c:\Docker\drbs-landing-page-main

# Copy the secure production file to .env
Copy-Item .env.secure.production .env

# Copy the docker-compose environment file to root .env
Copy-Item .env.docker-compose.production .env -Force
```

**⚠️ IMPORTANT:** The root `.env` file is for docker-compose.yml variables.

### Step 2: Verify Configuration

```powershell
# Check that .env file exists
Test-Path .env

# Verify it's not empty
Get-Content .env | Select-Object -First 5
```

You should see:
```
# ============================================
# DRBS LANDING PAGE - PRODUCTION ENVIRONMENT
# ============================================
```

### Step 3: Build Docker Images

```powershell
# Build all containers (this may take 5-10 minutes)
docker-compose build --no-cache
```

**Expected output:**
```
Building app
Step 1/XX : FROM php:8.1-apache
...
Successfully built [image-id]
Successfully tagged drbs-landing-page-main_app:latest
```

### Step 4: Start All Services

```powershell
# Start all containers in detached mode
docker-compose up -d
```

**Expected output:**
```
✔ Container drbs-mysql              Started
✔ Container drbs-app                Started
✔ Container drbs-cloudflare-tunnel  Started
```

### Step 5: Verify Containers Are Running

```powershell
# Check container status
docker-compose ps
```

**Expected output:**
```
NAME                         STATUS
drbs-app                     Up (healthy)
drbs-mysql                   Up (healthy)
drbs-cloudflare-tunnel       Up (healthy)
```

**If containers show "starting" or "unhealthy":**
```powershell
# Wait 30 seconds and check again
Start-Sleep -Seconds 30
docker-compose ps

# Check logs if still unhealthy
docker-compose logs app
docker-compose logs db
```

### Step 6: Initialize Laravel Application

```powershell
# 1. Generate application key
docker-compose exec app php artisan key:generate

# 2. Run database migrations
docker-compose exec app php artisan migrate --force

# 3. Create admin user (CRITICAL!)
docker-compose exec app php artisan db:seed --class=AdminUserSeeder

# 4. Cache configuration for performance
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache

# 5. Set proper permissions
docker-compose exec app chown -R www-data:www-data /var/www/html/storage
docker-compose exec app chmod -R 755 /var/www/html/storage
```

**Expected output for admin seeder:**
```
Admin user created successfully!
Email: therandombytesolution@gmail.com
Password: (set from ADMIN_PASSWORD in .env)
Please keep your credentials secure!
```

### Step 7: Verify Deployment

#### Check Application Health
```powershell
# Test health endpoint
curl https://drbs.theonedesk.site/health
```

**Expected:** `healthy`

#### Check Cloudflare Tunnel
```powershell
# View tunnel logs
docker-compose logs cloudflared
```

**Look for:** `"Connection registered"` or `"Registered tunnel connection"`

#### Check Application Logs
```powershell
# View application logs
docker-compose logs -f app
```

Press `Ctrl+C` to exit.

### Step 8: Test Admin Access

1. **Open browser and navigate to:**
   ```
   https://drbs.theonedesk.site/admin/login
   ```

2. **Login with your credentials:**
   - **Email:** `therandombytesolution@gmail.com`
   - **Password:** `=h}+_ZF+yn>FEaR}58P:@Lc[1zL.cc$y`

3. **Verify you can access:**
   - Dashboard: `https://drbs.theonedesk.site/admin`
   - Tickets: `https://drbs.theonedesk.site/admin/tickets`
   - Registrations: `https://drbs.theonedesk.site/admin/registrations`

4. **Test logout:**
   - Click logout button in sidebar
   - Verify you're redirected to login page
   - Try accessing `/admin` - should redirect to login

---

## 🔒 Security Verification

### Test Authentication Protection

```powershell
# Try accessing admin without login (should redirect)
curl -I https://drbs.theonedesk.site/admin
```

**Expected:** `302 Found` (redirect to login)

### Test Rate Limiting

1. Go to login page
2. Enter wrong password 6 times
3. Should see: "Too many login attempts. Please try again in X seconds."

### Verify HTTPS

1. Open `https://drbs.theonedesk.site`
2. Click padlock icon in browser
3. Verify certificate is valid (Cloudflare)

---

## 📊 Post-Deployment Tasks

### 1. Store Credentials Securely

**⚠️ CRITICAL:** Save these files to your password manager:
- `.env.secure.production`
- `.env.docker-compose.production`

**Recommended password managers:**
- 1Password
- Bitwarden
- LastPass
- KeePass

**DO NOT:**
- ❌ Email passwords to yourself
- ❌ Store in plain text files
- ❌ Share via chat/messaging apps
- ❌ Commit to git

### 2. Configure Cloudflare Security

1. **Go to:** https://one.dash.cloudflare.com/
2. **Select your domain:** drbs.theonedesk.site
3. **SSL/TLS Settings:**
   - Mode: **Full (strict)**
   - Always Use HTTPS: **ON**
   - Minimum TLS Version: **1.2**
   - HSTS: **Enable** (max-age: 31536000)

4. **Security Settings:**
   - Security Level: **Medium** or **High**
   - Bot Fight Mode: **ON**
   - Challenge Passage: **30 minutes**

5. **Firewall (WAF):**
   - Enable managed rules
   - Add rate limiting rule:
     - Path: `/admin/login`
     - Requests: 10 per minute
     - Action: Block

6. **Page Rules (Optional):**
   - URL: `*drbs.theonedesk.site/admin/*`
   - Cache Level: Bypass
   - Security Level: High

### 3. Set Up Monitoring

**Uptime Monitoring:**
- Use UptimeRobot (free): https://uptimerobot.com/
- Monitor: `https://drbs.theonedesk.site/health`
- Alert email: therandombytesolution@gmail.com

**Container Monitoring:**
```powershell
# Check resource usage
docker stats

# Set up alerts for high CPU/memory
```

### 4. Configure Backups

**Database Backup Script:**
```powershell
# Create backup directory
New-Item -ItemType Directory -Force -Path backups

# Backup database
docker-compose exec -T db mysqldump -u drbs_user -p'}vRc7+fa6l)FD9{T.7|#a{UAZ1:=CZ|_' drbs_db > backups/db_backup_$(Get-Date -Format 'yyyyMMdd_HHmmss').sql
```

**Automated Backup (Windows Task Scheduler):**
1. Open Task Scheduler
2. Create Basic Task
3. Name: "DRBS Database Backup"
4. Trigger: Daily at 2:00 AM
5. Action: Start a program
6. Program: `powershell.exe`
7. Arguments: `-File "C:\Docker\drbs-landing-page-main\backup-script.ps1"`

**Create backup-script.ps1:**
```powershell
cd C:\Docker\drbs-landing-page-main
$date = Get-Date -Format "yyyyMMdd_HHmmss"
docker-compose exec -T db mysqldump -u drbs_user -p'}vRc7+fa6l)FD9{T.7|#a{UAZ1:=CZ|_' drbs_db | Out-File "backups/db_$date.sql"
Compress-Archive -Path "backups/db_$date.sql" -DestinationPath "backups/db_$date.zip"
Remove-Item "backups/db_$date.sql"

# Keep only last 30 days
Get-ChildItem backups/*.zip | Where-Object {$_.LastWriteTime -lt (Get-Date).AddDays(-30)} | Remove-Item
```

---

## 🔧 Maintenance Commands

### View Logs
```powershell
# All services
docker-compose logs -f

# Specific service
docker-compose logs -f app
docker-compose logs -f db
docker-compose logs -f cloudflared

# Laravel application logs
docker-compose exec app tail -f storage/logs/laravel.log
```

### Restart Services
```powershell
# Restart all
docker-compose restart

# Restart specific service
docker-compose restart app
docker-compose restart db
```

### Update Application
```powershell
# Pull latest code (if using git)
git pull origin main

# Rebuild and restart
docker-compose up -d --build

# Clear caches
docker-compose exec app php artisan optimize:clear
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache
```

### Database Management
```powershell
# Access MySQL CLI
docker-compose exec db mysql -u drbs_user -p drbs_db
# Password: }vRc7+fa6l)FD9{T.7|#a{UAZ1:=CZ|_

# Run migrations
docker-compose exec app php artisan migrate --force

# Rollback last migration
docker-compose exec app php artisan migrate:rollback
```

### Admin User Management
```powershell
# Reset admin password
docker-compose exec app php artisan tinker
>>> $user = User::where('email', 'therandombytesolution@gmail.com')->first();
>>> $user->password = Hash::make('new_password_here');
>>> $user->save();
>>> exit
```

---

## 🆘 Troubleshooting

### Issue: Containers won't start

```powershell
# Check logs
docker-compose logs

# Remove and recreate
docker-compose down
docker-compose up -d

# If still failing, rebuild
docker-compose down -v
docker-compose build --no-cache
docker-compose up -d
```

### Issue: Cannot login to admin panel

```powershell
# Verify admin user exists
docker-compose exec app php artisan tinker
>>> User::where('email', 'therandombytesolution@gmail.com')->first();

# If null, recreate
>>> exit
docker-compose exec app php artisan db:seed --class=AdminUserSeeder
```

### Issue: "Too many login attempts"

```powershell
# Clear cache
docker-compose exec app php artisan cache:clear

# Or wait 60 seconds
```

### Issue: Database connection failed

```powershell
# Verify credentials
docker-compose exec app cat .env | Select-String "DB_"

# Check MySQL is running
docker-compose ps db

# View MySQL logs
docker-compose logs db
```

### Issue: Cloudflare tunnel not connecting

```powershell
# Check tunnel logs
docker-compose logs cloudflared

# Verify token is correct
docker-compose exec cloudflared env | Select-String "CLOUDFLARE"

# Restart tunnel
docker-compose restart cloudflared
```

### Issue: 500 Internal Server Error

```powershell
# Check Laravel logs
docker-compose exec app tail -50 storage/logs/laravel.log

# Check permissions
docker-compose exec app ls -la storage/

# Fix permissions
docker-compose exec app chown -R www-data:www-data storage/
docker-compose exec app chmod -R 755 storage/

# Clear all caches
docker-compose exec app php artisan optimize:clear
```

---

## 📞 Support & Resources

### Documentation
- **Security Setup:** `SECURITY-SETUP.md`
- **Quick Reference:** `SECURITY-IMPLEMENTATION-SUMMARY.md`
- **Main README:** `README.md`
- **Cloudflare Guide:** `emdeefiles/CLOUDFLARE-ONLY-DEPLOYMENT.md`

### Important URLs
- **Public Site:** https://drbs.theonedesk.site
- **Admin Login:** https://drbs.theonedesk.site/admin/login
- **Health Check:** https://drbs.theonedesk.site/health
- **Cloudflare Dashboard:** https://one.dash.cloudflare.com/

### Your Credentials
- **Admin Email:** therandombytesolution@gmail.com
- **Admin Password:** See `.env.secure.production` file
- **Database Password:** See `.env.secure.production` file

---

## ✅ Deployment Checklist

- [ ] Docker Desktop running
- [ ] `.env` file created from `.env.secure.production`
- [ ] Docker images built successfully
- [ ] All containers started and healthy
- [ ] APP_KEY generated
- [ ] Database migrations run
- [ ] Admin user seeded
- [ ] Laravel caches optimized
- [ ] Storage permissions set
- [ ] Public URL accessible
- [ ] Health check passing
- [ ] Admin login working
- [ ] Admin routes protected
- [ ] Logout working
- [ ] Cloudflare SSL configured (Full strict)
- [ ] Cloudflare WAF enabled
- [ ] Uptime monitoring configured
- [ ] Database backups configured
- [ ] Credentials stored in password manager
- [ ] Rate limiting tested

---

## 🎉 Success!

Your DRBS Landing Page is now deployed with:
- ✅ Secure 32-character passwords
- ✅ Admin authentication enabled
- ✅ Cloudflare Tunnel active
- ✅ HTTPS enforced
- ✅ Rate limiting active
- ✅ Production-ready configuration

**Next Steps:**
1. Test all functionality
2. Configure Cloudflare security settings
3. Set up monitoring and backups
4. Store credentials securely
5. Schedule password rotation (90 days)

**Need help?** Check the troubleshooting section above or review the documentation files.

---

**Generated:** Oct 21, 2025  
**For:** therandombytesolution@gmail.com  
**Environment:** Production (Cloudflare Tunnel)
