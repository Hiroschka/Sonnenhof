# Sonnenhof CMS - Shared Hosting Deployment Guide

## Overview

This is a **PHP + MySQL** based CMS that works on any shared hosting with FTP access. No Node.js, no build process, no installation needed - just upload files and configure the database.

## ✨ What You Get

- **100% Static HTML Website** - Works without any special server requirements
- **PHP Admin Panel** - Manage all content from a simple admin interface
- **MySQL Database** - Store and manage all your content
- **REST API** - AJAX calls from frontend to backend
- **FTP Ready** - Just upload files, no command line needed
- **No Dependencies** - Works on any shared hosting

## 📋 Requirements

**Server Requirements (Standard Shared Hosting):**
- PHP 7.0+ (most hosting has PHP 8.0+)
- MySQL 5.7+ or MariaDB
- FTP/SFTP access
- cPanel or similar control panel (optional but helpful)

**Your Local Machine:**
- FTP Client (FileZilla, Transmit, etc.)
- Text Editor (VS Code, Sublime, etc.)
- Web Browser

## 🚀 Step-by-Step Deployment

### Step 1: Create FTP Account & Connect

1. Login to your hosting control panel (cPanel)
2. Create a new FTP user or use existing account
3. Note your:
   - FTP Host: `ftp.yourdomain.com` or your hosting's server
   - FTP Username
   - FTP Password
   - FTP Port (usually 21)

4. Open your FTP client (FileZilla):
   - Host: `ftp://your-domain.com` or `your-hosting-ftp-server.com`
   - Username: your FTP username
   - Password: your FTP password
   - Port: 21 (or 22 for SFTP)

### Step 2: Create MySQL Database

1. In cPanel, go to **MySQL Databases**
2. Create new database:
   - Database name: `sonnenhof_cms`
3. Create new user:
   - Username: `cms_user`
   - Password: Generate strong password (save it!)
4. Add user to database with **ALL PRIVILEGES**

### Step 3: Upload Files via FTP

1. In FileZilla, navigate to `public_html` folder (your website root)
2. Download the entire `public_html` folder from your computer
3. Upload ALL files from `public_html` to your hosting's `public_html`

**Files to upload:**
```
public_html/
├── index.html              (main website)
├── admin/                  (admin panel)
│   ├── login.php
│   ├── dashboard.php
│   ├── services.php
│   ├── service-edit.php
│   ├── service-delete.php
│   ├── pages.php
│   ├── blog.php
│   ├── testimonials.php
│   ├── messages.php
│   ├── settings.php
│   └── logout.php
├── api/
│   └── api.php            (REST API)
├── includes/
│   └── config.php         (database config)
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── app.js
│   └── images/
└── .htaccess             (if needed)
```

### Step 4: Configure Database Connection

1. Edit `includes/config.php` in your FTP client:
   - Find these lines:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'cms_user');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'sonnenhof_cms');
   ```
   
2. Replace with your database credentials:
   ```php
   define('DB_HOST', 'localhost');  // or your DB host from cPanel
   define('DB_USER', 'cms_user');
   define('DB_PASS', 'your_strong_password');
   define('DB_NAME', 'sonnenhof_cms');
   
   define('SITE_URL', 'https://yourwebsite.com');
   define('SITE_NAME', 'Sonnenhof Reittherapie');
   ```

3. Save and upload the file

### Step 5: Import Database Schema

1. In cPanel, go to **phpMyAdmin**
2. Click on your database: `sonnenhof_cms`
3. Click **Import** tab
4. Click **Choose File** and select `database.sql`
5. Click **Go/Import**

✓ Your database is now set up with all tables!

### Step 6: Test Your Website

1. Visit your domain: `https://yourwebsite.com`
2. You should see the Sonnenhof homepage
3. Click **Admin** link in top menu
4. Login with credentials:
   - Username: `admin`
   - Password: `admin123`

**⚠️ CHANGE DEFAULT PASSWORD IMMEDIATELY!**

### Step 7: Change Admin Password

1. In cPanel, go to **phpMyAdmin**
2. Click your database
3. Click table `users`
4. Find user `admin` and click **Edit**
5. Update password (it's hashed with bcrypt)

**To generate a new password hash:**
- Use online tool: https://www.php.net/manual/en/function.password-hash.php
- Or run in PHP:
  ```php
  echo password_hash('your_new_password', PASSWORD_DEFAULT);
  ```

## 🎯 Now You Can:

**As Website Visitor:**
- Browse the website
- Submit contact form
- Read all content

**As Admin (http://yourwebsite.com/admin):**
- Login to admin panel
- Manage services (add/edit/delete)
- View contact messages
- Update site settings
- Browse pages & blog sections

## 📝 Managing Content

### Add a New Service

1. Login to admin panel
2. Click **Services**
3. Click **+ Add Service**
4. Fill in:
   - Title
   - Description
   - Detailed Description (optional)
   - Order (display order)
   - Publish checkbox
5. Click **Save Service**

### View Contact Messages

1. Login to admin panel
2. Click **Messages**
3. See all submitted contact forms
4. Mark as read / Delete as needed

### Update Site Settings

1. Login to admin panel  
2. Click **Settings**
3. Update:
   - Site name
   - Site description
   - Contact email
   - Contact phone
4. Click **Save Changes**

## 🔒 Security Checklist

- [ ] Change default admin password
- [ ] Use HTTPS (most hosting has free SSL)
- [ ] Set config.php to not be publicly readable (optional)
- [ ] Change database username/password
- [ ] Regular database backups

## 🆘 Troubleshooting

### "Can't connect to database"
- Check DB_HOST, DB_USER, DB_PASS in `config.php`
- Verify database exists in phpMyAdmin
- Verify FTP user has write permissions

### "Admin login not working"
- Verify users table exists in database
- Check username is 'admin'
- Reset password using phpMyAdmin

### "Website shows blank page"
- Check PHP errors: Look in hosting control panel for error logs
- Verify all files uploaded correctly
- Check file permissions (should be 644 for files, 755 for folders)

### "Contact form not working"
- Verify API file at `/api/api.php`
- Check database connection
- Check contact_submissions table exists

### "Styles not loading"
- Check `/assets/css/style.css` exists
- Check path in html file (`/assets/css/style.css`)
- Clear browser cache

## 📱 Customization

### Change Colors
Edit `/assets/css/style.css`:
```css
:root {
    --primary: #5a7c3c;        /* Green */
    --secondary: #d4af37;      /* Gold */
    --light-bg: #f9f7f4;       /* Light beige */
}
```

### Change Company Info
In `/includes/config.php`:
```php
define('SITE_URL', 'https://yourwebsite.com');
define('SITE_NAME', 'Your Company Name');
```

Or in Admin → Settings

### Add Logo/Images
1. Upload to `/assets/images/` via FTP
2. Reference in HTML/CSS with path: `/assets/images/logo.png`

## 📧 Email Notifications (Optional)

To send email when contact form submitted, add to `api.php`:
```php
mail('admin@email.com', 'New Contact: ' . $name, $message);
```

## 🔄 Regular Maintenance

**Weekly:**
- Check contact messages
- Review analytics

**Monthly:**
- Update content
- Backup database (cPanel → Backups)

**Quarterly:**
- Review and update services
- Update testimonials
- Security review

## 📞 Support Resources

- PHP Documentation: https://www.php.net/manual/
- MySQL Documentation: https://dev.mysql.com/doc/
- cPanel Help: https://docs.cpanel.net/
- FileZilla Help: https://wiki.filezilla-project.org/

## ✅ Deployment Checklist

- [ ] FTP account created and connected
- [ ] MySQL database created
- [ ] All files uploaded via FTP
- [ ] config.php updated with DB credentials
- [ ] Database schema imported
- [ ] Website loads at domain
- [ ] Admin login works
- [ ] Admin password changed
- [ ] Contact form tested
- [ ] Services display correctly

## 🎉 You're Done!

Your website is now live. Schedule regular content updates and monitor contact submissions.

For customizations or questions, refer to the file comments or documentation in each PHP file.

---

**Support Files:**
- `README-FTP.md` - This file
- `database.sql` - Database schema
- `public_html/includes/config.php` - Database configuration
- `public_html/admin/` - Admin panel files
- `public_html/api/api.php` - Backend API
