# 🌐 DRBS Landing Page

A secure, production-ready Laravel landing page for DRBS Internet services with Docker deployment and Cloudflare Tunnel integration.

## 🚀 Quick Start

### Prerequisites
- Docker Desktop installed and running
- Cloudflare account with tunnel token
- Strong passwords generated (see below)

### Generate Secure Passwords

```powershell
# PowerShell - Run 3 times for different passwords
Add-Type -AssemblyName System.Web
[System.Web.Security.Membership]::GeneratePassword(32,10)
```

### Deploy in 5 Steps

```bash
# 1. Configure environment
cp .env.docker.example .env
# Edit .env with your secure passwords and Cloudflare token

# 2. Build and start containers
docker-compose build --no-cache
docker-compose up -d

# 3. Initialize application
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate --force
docker-compose exec app php artisan db:seed --class=AdminUserSeeder

# 4. Optimize for production
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache

# 5. Verify deployment
docker-compose ps
```

## 🔐 Security Features

### ✅ Admin Authentication (NEW!)
- **Login required** for all admin routes
- **Rate limiting** (5 attempts/minute)
- **Secure sessions** (httponly, secure, samesite)
- **Password hashing** with bcrypt
- **CSRF protection** enabled

### ✅ Database Security
- **No default passwords** in codebase
- **Environment-based** credentials
- **Strong password requirements** (32+ characters)

### ✅ Container Security
- Non-root execution
- Dropped capabilities (CAP_DROP ALL)
- No-new-privileges flag
- Read-only filesystems where possible
- Security headers (X-Frame-Options, CSP, etc.)

## 📚 Documentation

| Document | Description |
|----------|-------------|
| **[SECURITY-SETUP.md](SECURITY-SETUP.md)** | 🔐 Complete security configuration guide |
| **[SECURITY-IMPLEMENTATION-SUMMARY.md](SECURITY-IMPLEMENTATION-SUMMARY.md)** | 📋 Quick reference for security features |
| **[emdeefiles/CLOUDFLARE-ONLY-DEPLOYMENT.md](emdeefiles/CLOUDFLARE-ONLY-DEPLOYMENT.md)** | ☁️ Cloudflare Tunnel deployment guide |
| **[emdeefiles/DEPLOYMENT.md](emdeefiles/DEPLOYMENT.md)** | 🚀 General deployment instructions |

## 🌐 Access URLs

| Service | URL |
|---------|-----|
| **Public Website** | https://drbs.theonedesk.site |
| **Admin Login** | https://drbs.theonedesk.site/admin/login |
| **Admin Dashboard** | https://drbs.theonedesk.site/admin |
| **Health Check** | https://drbs.theonedesk.site/health |

## 🛠️ Common Commands

### Application Management
```bash
# View logs
docker-compose logs -f

# Restart services
docker-compose restart

# Stop all services
docker-compose down

# Update and rebuild
git pull && docker-compose up -d --build
```

### Admin User Management
```bash
# Create admin user
docker-compose exec app php artisan db:seed --class=AdminUserSeeder

# Reset admin password
docker-compose exec app php artisan tinker
>>> $user = User::where('email', 'admin@drbs.local')->first();
>>> $user->password = Hash::make('new_password');
>>> $user->save();
```

### Cache Management
```bash
# Clear all caches
docker-compose exec app php artisan optimize:clear

# Rebuild caches
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache
```

### Database Management
```bash
# Access MySQL CLI
docker-compose exec db mysql -u drbs_user -p drbs_db

# Backup database
docker-compose exec db mysqldump -u drbs_user -p drbs_db > backup.sql

# Run migrations
docker-compose exec app php artisan migrate --force
```

## 📋 Deployment Checklist

### Before Deployment
- [ ] Generate 3 unique strong passwords (32+ chars)
- [ ] Create `.env` file from `.env.docker.example`
- [ ] Set `DB_PASSWORD` in `.env`
- [ ] Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env`
- [ ] Set `CLOUDFLARE_TUNNEL_TOKEN` in `.env`
- [ ] Verify Docker Desktop is running

### During Deployment
- [ ] Build Docker images successfully
- [ ] Start all containers (app, db, cloudflared)
- [ ] Generate `APP_KEY`
- [ ] Run database migrations
- [ ] Seed admin user
- [ ] Cache Laravel configuration
- [ ] Set storage permissions

### After Deployment
- [ ] Verify all containers are healthy
- [ ] Test public URL access
- [ ] Test health check endpoint
- [ ] **Test admin login** at `/admin/login`
- [ ] **Verify admin routes are protected**
- [ ] Test logout functionality
- [ ] Configure Cloudflare SSL/TLS (Full strict)
- [ ] Enable Cloudflare WAF rules
- [ ] Set up backup strategy
- [ ] Store passwords in password manager

## 🔒 Security Requirements

### Required Environment Variables
```env
# Database
DB_PASSWORD=CHANGE_THIS_TO_SECURE_PASSWORD

# Admin User (REQUIRED for admin panel access)
ADMIN_NAME="DRBS Administrator"
ADMIN_EMAIL=admin@yourdomain.com
ADMIN_PASSWORD=CHANGE_THIS_TO_SECURE_PASSWORD

# Cloudflare
CLOUDFLARE_TUNNEL_TOKEN=your_tunnel_token_here
```

### Password Requirements
- ✅ Minimum 32 characters
- ✅ Mix of uppercase, lowercase, numbers, symbols
- ✅ Unique for each credential
- ✅ Never reuse from other systems
- ❌ Never use default passwords

### What's Protected
```
✅ /admin/*              - Requires authentication
✅ /admin/tickets        - Requires authentication
✅ /admin/registrations  - Requires authentication
✅ /admin/logout         - Requires authentication
🌐 /admin/login          - Public (login page)
🌐 /                     - Public (homepage)
🌐 /register             - Public (registration form)
🌐 /support              - Public (support form)
```

## 🏗️ Architecture

```
Internet
   ↓
Cloudflare Edge (DDoS, WAF, SSL)
   ↓
Cloudflare Tunnel (Zero Trust)
   ↓
Docker Network (drbs-network)
   ├── cloudflared (Tunnel connector)
   ├── app (Laravel + Apache + PHP 8.1)
   └── db (MySQL 8.0)
```

**Key Features:**
- No exposed ports on host (Cloudflare-only access)
- Automatic HTTPS via Cloudflare
- Admin authentication with rate limiting
- Secure session management
- Production-optimized PHP/MySQL

## 📊 Tech Stack

| Component | Version | Purpose |
|-----------|---------|---------|
| **Laravel** | 9.x | PHP Framework |
| **PHP** | 8.1 | Application Runtime |
| **MySQL** | 8.0 | Database |
| **Apache** | 2.4 | Web Server |
| **Docker** | Latest | Containerization |
| **Cloudflare Tunnel** | Latest | Secure Access |

## 🆘 Troubleshooting

### Cannot access admin panel
```bash
# Verify admin user exists
docker-compose exec app php artisan tinker
>>> User::where('email', 'admin@drbs.local')->first();

# Recreate if needed
docker-compose exec app php artisan db:seed --class=AdminUserSeeder
```

### "Too many login attempts"
```bash
# Wait 60 seconds, or clear cache
docker-compose exec app php artisan cache:clear
```

### Containers not starting
```bash
# Check logs
docker-compose logs

# Rebuild from scratch
docker-compose down -v
docker-compose build --no-cache
docker-compose up -d
```

### Database connection failed
```bash
# Verify credentials match
docker-compose exec app cat .env | grep DB_

# Check MySQL is running
docker-compose ps db
docker-compose logs db
```

## 📞 Support

For detailed troubleshooting and security configuration:
- See **[SECURITY-SETUP.md](SECURITY-SETUP.md)** for admin authentication
- See **[emdeefiles/CLOUDFLARE-ONLY-DEPLOYMENT.md](emdeefiles/CLOUDFLARE-ONLY-DEPLOYMENT.md)** for deployment issues

## ⚠️ Important Security Notes

1. **Never commit `.env` files** - Already in `.gitignore`
2. **Change default admin email** - Don't use `admin@drbs.local` in production
3. **Use strong passwords** - Minimum 32 characters
4. **Rotate passwords regularly** - Every 90 days
5. **Enable Cloudflare WAF** - Additional protection layer
6. **Monitor login attempts** - Check logs regularly

## 🎯 What Changed (Security Update)

### ✅ Admin Authentication Implemented
- All admin routes now require login
- Rate limiting prevents brute force attacks
- Secure session management enabled
- Beautiful login page created

### ✅ Database Security Enhanced
- Removed default password `Pa$$w*rd@DanDrev029`
- All `.env` examples use placeholders
- Strong password requirements documented

### 📁 New Files Created
- `app/Http/Middleware/AdminAuth.php`
- `app/Http/Controllers/Admin/AuthController.php`
- `resources/views/admin/auth/login.blade.php`
- `database/seeders/AdminUserSeeder.php`
- `SECURITY-SETUP.md`
- `SECURITY-IMPLEMENTATION-SUMMARY.md`

## 📜 License

MIT License - See LICENSE file for details

---

**🎉 Your application is production-ready with enterprise-grade security!**

For detailed setup instructions, start with: **[SECURITY-SETUP.md](SECURITY-SETUP.md)**
