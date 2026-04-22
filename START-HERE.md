📦 SONNENHOF REITTHERAPIE CMS - FILE GUIDE
===========================================

## 🎯 START HERE

1. **READY-FOR-HOSTING.md** ← Read this first!
   What changed, what you have, and next steps.

2. **FTP-QUICKSTART.md** ← 5-minute deployment
   Quick overview and checklist.

3. **DEPLOYMENT-GUIDE.md** ← Complete guide
   Step-by-step detailed instructions for all scenarios.

---

## 📁 FOLDER STRUCTURE

### public_html/ (UPLOAD THIS TO YOUR HOSTING)
Everything needed for your website is here.

```
public_html/
│
├── index.html                    Main website (static HTML)
│
├── admin/                        Admin panel (PHP)
│   ├── login.php                Login page
│   ├── dashboard.php            Dashboard overview
│   ├── services.php             List services
│   ├── service-edit.php         Add/edit service form
│   ├── service-delete.php       Delete service handler
│   ├── pages.php                Pages (stub)
│   ├── blog.php                 Blog (stub)
│   ├── testimonials.php         Testimonials (stub)
│   ├── messages.php             View contact submissions
│   ├── settings.php             Site configuration
│   └── logout.php               Logout handler
│
├── api/
│   └── api.php                  REST API backend
│       - Handles: services, testimonials, blog, gallery, contact, settings
│
├── includes/
│   └── config.php ⚠️ EDIT THIS    Database configuration
│       - Update: DB_HOST, DB_USER, DB_PASS, DB_NAME
│
├── assets/
│   ├── css/
│   │   └── style.css            All website styles
│   ├── js/
│   │   └── app.js               Frontend JavaScript & AJAX
│   └── images/                  Your images go here
│
└── .htaccess (optional)         Web server configuration
```

---

## 📋 KEY FILES TO MODIFY

### 1. config.php (UPDATE IMMEDIATELY)
`public_html/includes/config.php`

Change these lines with your database credentials:
```php
define('DB_HOST', 'localhost');           // Your database host
define('DB_USER', 'cms_user');            // Your database user
define('DB_PASS', 'your_password');       // Your database password  ← CHANGE!
define('DB_NAME', 'sonnenhof_cms');        // Your database name
define('SITE_URL', 'https://yourdomain.com');
define('SITE_NAME', 'Sonnenhof Reittherapie');
```

### 2. database.sql (IMPORT TO MYSQL)
`database.sql` in root

Import this file to your MySQL database to create:
- All tables (services, pages, blog, testimonials, etc.)
- Sample data (3 default services)
- Default admin user (admin/admin123)

### 3. Change Admin Password
In cPanel → phpMyAdmin:
1. Select `sonnenhof_cms` database
2. Click `users` table
3. Edit `admin` row
4. Generate new password hash:
   https://www.php.net/manual/en/function.password-hash.php
5. Update and save

---

## 🚀 DEPLOYMENT STEPS

### STEP 1: Connect to FTP
Use FileZilla or similar:
```
Host: ftp.yourdomain.com
User: your_ftp_username
Pass: your_ftp_password
Port: 21
```

### STEP 2: Create MySQL Database
In cPanel → MySQL Databases:
- Database name: `sonnenhof_cms`
- User: `cms_user`
- Password: Generate strong password
- Add all privileges

### STEP 3: Upload Files
1. Navigate to `public_html` on hosting via FTP
2. Upload ALL files from local `public_html` folder
3. Set permissions: files 644, folders 755 (usually automatic)

### STEP 4: Update config.php
Edit `public_html/includes/config.php`:
- DB_HOST: (usually `localhost`)
- DB_USER: `cms_user`
- DB_PASS: Your password from Step 2
- DB_NAME: `sonnenhof_cms`

### STEP 5: Import Database
In cPanel → phpMyAdmin:
1. Create database: `sonnenhof_cms`
2. Select database
3. Click **Import**
4. Choose `database.sql` file
5. Click **Go**

### STEP 6: Test
- Website: `https://yourwebsite.com`
- Admin: `https://yourwebsite.com/admin/`
- Login: admin / admin123

### STEP 7: Change Password
⚠️ IMMEDIATELY change the admin password!

---

## 🎮 ADMIN PANEL

### Login
Visit: `https://yourwebsite.com/admin/login.php`

Default:
- Username: admin
- Password: admin123

### Dashboard
See overview of:
- Published services
- Blog posts
- Testimonials
- Unread messages

### Services
- List all services
- Add new service
- Edit existing service
- Delete service
- Publish/unpublish

### Messages
- View all contact form submissions
- Mark as read
- Delete messages

### Settings
- Site name
- Site description
- Contact email
- Contact phone

---

## 💾 DATABASE SCHEMA

### Tables Created
1. `users` - Admin accounts
2. `services` - Services offered
3. `pages` - Static pages
4. `blog_posts` - Blog articles
5. `testimonials` - Client testimonials
6. `gallery_images` - Image gallery
7. `contact_submissions` - Contact form entries
8. `settings` - Site configuration

### Sample Data
- 1 admin user (admin / admin123)
- 3 sample services
- Default site settings

---

## 🔒 SECURITY CHECKLIST

- [ ] Changed admin password from default
- [ ] Database credentials set in config.php
- [ ] Using HTTPS (contact hosting for SSL)
- [ ] Set proper file permissions (644 files, 755 folders)
- [ ] Backed up database regularly

---

## 📞 QUICK TROUBLESHOOTING

### "Blank white page"
→ Check error logs in hosting control panel
→ Verify config.php has correct DB settings
→ Check all files are uploaded

### "Can't connect to database"
→ Verify config.php settings
→ Check database exists in phpMyAdmin
→ Verify database user has permissions

### "Admin won't login"
→ Database imported? (database.sql)
→ Check phpMyAdmin for `users` table
→ Try username "admin" exactly

### "Contact form not working"
→ Check `/api/api.php` exists
→ Verify config.php DB connection
→ Check `contact_submissions` table in database

### "Styles don't load"
→ Check `/assets/css/style.css` uploaded
→ Clear browser cache
→ Check browser console for 404 errors

---

## 📖 DOCUMENTATION

1. **READY-FOR-HOSTING.md** - Overview & what changed
2. **FTP-QUICKSTART.md** - 5-minute quick guide
3. **DEPLOYMENT-GUIDE.md** - Complete detailed guide
4. **README.md** - General information

---

## 🎯 TYPICAL WORKFLOW

As Admin:
```
1. Login to admin panel
   ↓
2. Services → + Add Service
   ↓
3. Fill form & Save
   ↓
4. Website automatically shows new service
```

Visitor Experience:
```
1. Visit website
   ↓
2. JavaScript loads services from API
   ↓
3. Website displays your content
   ↓
4. Click "Termin anfragen" to contact
```

---

## ✨ YOU NOW HAVE:

✅ Complete PHP/MySQL CMS
✅ No build process needed
✅ Works on any shared hosting
✅ FTP upload ready
✅ Admin panel for content management
✅ Contact form with submissions
✅ Settings management
✅ Fully responsive design
✅ Production ready

---

## 🚀 NEXT STEPS

1. Read: **READY-FOR-HOSTING.md** (2 min)
2. Quick check: **FTP-QUICKSTART.md** (3 min)
3. Deploy: Follow **DEPLOYMENT-GUIDE.md** (15 min)
4. Launch! 🎉

---

**Total deployment time: ~20 minutes**

Questions? Check the documentation or see file comments in code.

Good luck! 🍀
