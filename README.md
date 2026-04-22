# Sonnenhof Reittherapie - CMS Website (PHP + MySQL)

A complete CMS website for Sonnenhof Reittherapie built with **PHP**, **MySQL**, and vanilla **HTML/CSS/JavaScript**.

**Perfect for shared hosting with FTP access - no installation, no build process, just upload and go!**

## Project Structure

```
website/
├── public_html/              # Upload this folder to your hosting
│   ├── index.html            # Main website (static HTML)
│   ├── admin/                # Admin panel (PHP)
│   │   ├── login.php
│   │   ├── dashboard.php
│   │   ├── services.php
│   │   ├── service-edit.php
│   │   ├── service-delete.php
│   │   ├── messages.php
│   │   ├── settings.php
│   │   └── logout.php
│   ├── api/
│   │   └── api.php           # REST API (PHP)
│   ├── includes/
│   │   └── config.php        # Database configuration
│   └── assets/
│       ├── css/style.css
│       ├── js/app.js
│       └── images/
├── database.sql              # Database schema
├── DEPLOYMENT-GUIDE.md       # Full setup instructions
├── FTP-QUICKSTART.md        # Quick 5-minute guide
└── backend/, frontend/ (old) # ⚠️ Delete - not used anymore
```

## ✨ Features

- ✅ **Static HTML Website** - No server-side rendering needed
- ✅ **Admin Panel** - Manage all content from browser
- ✅ **Service Management** - Add/edit/delete services
- ✅ **Contact Form** - Receive and manage submissions
- ✅ **Site Settings** - Configure site info dynamically
- ✅ **Message Dashboard** - View all contact submissions
- ✅ **Responsive Design** - Mobile-friendly
- ✅ **PHP Backend** - Works on any shared hosting
- ✅ **MySQL Database** - Industry standard
- ✅ **FTP Ready** - Just upload files, no build needed

## 🚀 Quick Deployment (5 Minutes)

### For Windows Users:
```batch
1. Download all files to your computer
2. Connect to hosting via FTP (use FileZilla)
3. Upload public_html folder contents
4. Edit config.php with database credentials
5. Import database.sql via phpMyAdmin
6. Visit yourwebsite.com/admin
7. Login: admin / admin123
```

### Detailed Instructions:
See **`DEPLOYMENT-GUIDE.md`** or **`FTP-QUICKSTART.md`**

## 📋 Requirements

**Hosting (Standard Shared Hosting Includes):**
- PHP 7.0+ (most have 8.0+)
- MySQL 5.7+ or MariaDB
- FTP/SFTP access
- cPanel or similar control panel

**Local (Your Computer):**
- FTP Client (FileZilla - free)
- Text Editor (VS Code - free)
- Web Browser

## 📁 File Guide

| File/Folder | Purpose |
|-------------|---------|
| `index.html` | Main website (static HTML) |
| `admin/login.php` | Admin login page |
| `admin/dashboard.php` | Admin dashboard |
| `admin/services.php` | Manage services |
| `admin/messages.php` | View contact messages |
| `admin/settings.php` | Site configuration |
| `api/api.php` | Backend API endpoints |
| `includes/config.php` | Database configuration |
| `assets/css/style.css` | Website styles |
| `assets/js/app.js` | Frontend JavaScript |
| `database.sql` | Database schema |

## 🔑 Default Admin Credentials

```
Username: admin
Password: admin123
```

**⚠️ Change immediately after first login!**

To change password:
1. cPanel → phpMyAdmin
2. Select `users` table
3. Edit admin row
4. Generate new password hash: https://www.php.net/manual/en/function.password-hash.php

## 🎯 How Everything Works

```
1. Visitor arrives at website
   ↓
2. index.html loads (static HTML)
   ↓
3. JavaScript (app.js) fetches data from PHP API
   ↓
4. API (api.php) queries MySQL database
   ↓
5. Website displays content dynamically
```

```
Admin Process:
1. Admin logs in at /admin/login.php
   ↓
2. Creates/edits/deletes content via PHP forms
   ↓
3. Data saved to MySQL database
   ↓
4. Website automatically shows updated content
```

## 🛠️ Common Tasks

### Add a Service
1. Login: `yourwebsite.com/admin`
2. Services → + Add Service
3. Fill form → Save

### View Messages
1. Login to admin
2. Click Messages
3. See all contact submissions

### Change Site Info
1. Admin → Settings
2. Update name, email, phone
3. Save

### Update Password
1. cPanel → phpMyAdmin
2. users table → Edit admin
3. Change password hash

## 🔒 Security

✓ Use HTTPS (free SSL on most hosting)
✓ Change default admin password
✓ Change database credentials
✓ Hide config.php from public (optional)
✓ Regular database backups

## 📞 Support

For issues, see:
- `DEPLOYMENT-GUIDE.md` - Complete setup guide
- `FTP-QUICKSTART.md` - 5-minute quick guide
- File comments in code

## License

MIT License - Use freely for your business
