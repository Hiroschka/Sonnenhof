# Sonnenhof CMS - FTP Deployment (Simplified)

## Quick Start (5 Minutes)

### 1️⃣ Connect to FTP
```
Host: ftp.yourdomain.com
User: your_ftp_username
Pass: your_ftp_password
Port: 21
```
Use FileZilla or similar FTP client

### 2️⃣ Create Database
In cPanel → MySQL Databases:
- Create: `sonnenhof_cms`
- User: `cms_user` / `strong_password`
- Privileges: ALL

### 3️⃣ Upload Files
Upload all files from `public_html/` to your hosting's `public_html/`

### 4️⃣ Configure
Edit `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'cms_user');
define('DB_PASS', 'your_password');
define('DB_NAME', 'sonnenhof_cms');
```

### 5️⃣ Import Database
In cPanel → phpMyAdmin:
- Select `sonnenhof_cms`
- Import → Choose `database.sql`
- Click Import

### 6️⃣ Login
Visit: `https://yourwebsite.com/admin/`
- User: `admin`
- Pass: `admin123`

⚠️ **Change password immediately!**

---

## File Structure

```
your_website.com/public_html/
├── index.html                 ← Main website
├── admin/                      ← Admin panel
│   ├── login.php
│   ├── dashboard.php
│   ├── services.php
│   ├── service-edit.php
│   ├── messages.php
│   ├── settings.php
│   └── logout.php
├── api/
│   └── api.php                ← REST API for website
├── includes/
│   └── config.php             ← Database configuration
├── assets/
│   ├── css/style.css
│   └── js/app.js
└── .htaccess                  ← (optional)
```

---

## Common Tasks

### Add a Service
1. Admin → Services → + Add Service
2. Fill in title, description
3. Check "Published"
4. Save

### View Messages
1. Admin → Messages
2. See all contact form submissions
3. Mark as read or delete

### Change Settings
1. Admin → Settings
2. Update site name, email, phone
3. Save

### Change Admin Password
1. cPanel → phpMyAdmin
2. Click `users` table  
3. Edit `admin` row
4. Generate new hash at: https://www.php.net/manual/en/function.password-hash.php
5. Update password field

---

## Troubleshooting

| Problem | Solution |
|---------|----------|
| Blank page | Check error logs in hosting control panel; verify all files uploaded |
| Can't login | Check DB connection in config.php; verify database exists |
| Contact form not working | Verify `/api/api.php` exists and has correct DB config |
| Styles not loading | Check `/assets/css/style.css` exists; clear browser cache |

---

## Support

Refer to `DEPLOYMENT-GUIDE.md` for detailed information.

Full documentation: `README-FTP.md`
