# 🔐 Production Credentials Reference

**⚠️ CRITICAL: Store this file in your password manager and delete from disk after copying!**

---

## 📋 Generated Credentials

**Generated:** Oct 21, 2025  
**Environment:** Production  
**Admin Email:** therandombytesolution@gmail.com

---

## 🔑 Passwords

### Database Password
```
}vRc7+fa6l)FD9{T.7|#a{UAZ1:=CZ|_
```
**Used for:**
- Laravel database connection (DB_PASSWORD)
- MySQL user: `drbs_user`
- Database: `drbs_db`

### MySQL Root Password
```
pf#E]KI*80TTP^F*y^]zv{2WM;82R.j5
```
**Used for:**
- MySQL root user
- Database administration
- Emergency access

### Admin Panel Password
```
=h}+_ZF+yn>FEaR}58P:@Lc[1zL.cc$y
```
**Used for:**
- Admin login at: https://drbs.theonedesk.site/admin/login
- Email: therandombytesolution@gmail.com

---

## 🌐 Access Information

### Public URLs
- **Website:** https://drbs.theonedesk.site
- **Admin Login:** https://drbs.theonedesk.site/admin/login
- **Admin Dashboard:** https://drbs.theonedesk.site/admin
- **Health Check:** https://drbs.theonedesk.site/health

### Admin Login
- **Email:** therandombytesolution@gmail.com
- **Password:** `=h}+_ZF+yn>FEaR}58P:@Lc[1zL.cc$y`

---

## 📁 Configuration Files

### Application Environment (.env)
**Location:** `c:\Docker\drbs-landing-page-main\.env`  
**Source:** `.env.secure.production`

**Key variables:**
```env
DB_PASSWORD=}vRc7+fa6l)FD9{T.7|#a{UAZ1:=CZ|_
ADMIN_EMAIL=therandombytesolution@gmail.com
ADMIN_PASSWORD==h}+_ZF+yn>FEaR}58P:@Lc[1zL.cc$y
```

### Docker Compose Environment
**Location:** Root `.env` (for docker-compose.yml)  
**Source:** `.env.docker-compose.production`

**Key variables:**
```env
DB_PASSWORD=}vRc7+fa6l)FD9{T.7|#a{UAZ1:=CZ|_
MYSQL_ROOT_PASSWORD=pf#E]KI*80TTP^F*y^]zv{2WM;82R.j5
CLOUDFLARE_TUNNEL_TOKEN=eyJhIjoiYmUzYTVmZjhlOGRmZWE0YmE4NzExYTFlYjE2YzgxYTgiLCJ0IjoiM2U2NzVjMjktMzQ0Yi00ZDQzLWIzM2QtZDJmYzE1MWI5M2VhIiwicyI6IlpqTXlOMll4TWpndE0yTXpOaTAwTWpCbExXRTVNVGN0TlRJMFlXRTFaR013TkRGayJ9
```

---

## 🗄️ Database Access

### MySQL CLI Access
```powershell
docker-compose exec db mysql -u drbs_user -p drbs_db
```
**Password when prompted:** `}vRc7+fa6l)FD9{T.7|#a{UAZ1:=CZ|_`

### MySQL Root Access
```powershell
docker-compose exec db mysql -u root -p
```
**Password when prompted:** `pf#E]KI*80TTP^F*y^]zv{2WM;82R.j5`

---

## 🔄 Password Reset Commands

### Reset Admin Password
```powershell
docker-compose exec app php artisan tinker
```
```php
$user = User::where('email', 'therandombytesolution@gmail.com')->first();
$user->password = Hash::make('your_new_password_here');
$user->save();
exit
```

### Recreate Admin User
```powershell
docker-compose exec app php artisan db:seed --class=AdminUserSeeder
```

---

## 📊 Password Strength Analysis

All passwords are **cryptographically secure**:

| Password | Length | Entropy | Strength |
|----------|--------|---------|----------|
| Database | 32 chars | High | ⭐⭐⭐⭐⭐ |
| MySQL Root | 32 chars | High | ⭐⭐⭐⭐⭐ |
| Admin | 32 chars | High | ⭐⭐⭐⭐⭐ |

**Features:**
- ✅ 32+ characters each
- ✅ Mix of uppercase, lowercase, numbers, symbols
- ✅ Cryptographically random
- ✅ Unique for each service
- ✅ High entropy (resistant to brute force)

---

## ⚠️ Security Reminders

### DO:
- ✅ Store in password manager (1Password, Bitwarden, LastPass)
- ✅ Delete this file after copying to password manager
- ✅ Rotate passwords every 90 days
- ✅ Use 2FA on your email account
- ✅ Monitor login attempts regularly

### DON'T:
- ❌ Email passwords to yourself
- ❌ Store in plain text files
- ❌ Share via chat/messaging
- ❌ Commit to git
- ❌ Write on paper
- ❌ Store in browser (unless encrypted)

---

## 📅 Password Rotation Schedule

**Next rotation due:** January 19, 2026 (90 days)

**To rotate passwords:**
1. Generate new passwords using PowerShell
2. Update `.env` file
3. Update database password:
   ```sql
   ALTER USER 'drbs_user'@'%' IDENTIFIED BY 'new_password';
   FLUSH PRIVILEGES;
   ```
4. Restart containers:
   ```powershell
   docker-compose restart
   ```

---

## 🆘 Emergency Access

### If locked out of admin panel:
```powershell
# Reset password via tinker
docker-compose exec app php artisan tinker
>>> $user = User::where('email', 'therandombytesolution@gmail.com')->first();
>>> $user->password = Hash::make('temporary_password');
>>> $user->save();
```

### If database is corrupted:
```powershell
# Restore from backup
docker-compose exec -T db mysql -u root -p'pf#E]KI*80TTP^F*y^]zv{2WM;82R.j5' drbs_db < backups/latest_backup.sql
```

### If containers won't start:
```powershell
# Nuclear option - rebuild everything
docker-compose down -v
docker-compose build --no-cache
docker-compose up -d
# Then re-run migrations and seeder
```

---

## 📞 Quick Reference

**Admin Login URL:** https://drbs.theonedesk.site/admin/login  
**Admin Email:** therandombytesolution@gmail.com  
**Admin Password:** `=h}+_ZF+yn>FEaR}58P:@Lc[1zL.cc$y`

**Database User:** drbs_user  
**Database Password:** `}vRc7+fa6l)FD9{T.7|#a{UAZ1:=CZ|_`

**MySQL Root Password:** `pf#E]KI*80TTP^F*y^]zv{2WM;82R.j5`

---

**⚠️ IMPORTANT: After copying to your password manager, delete this file!**

```powershell
Remove-Item CREDENTIALS-REFERENCE.md
```

---

**Generated:** Oct 21, 2025  
**For:** therandombytesolution@gmail.com  
**Environment:** Production
