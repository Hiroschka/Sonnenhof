# Sonnenhof CMS - Admin Portal Setup Guide

## 📋 Quick Start

Follow these steps to get your admin portal working:

### Step 1: Initialize the Database
1. Open your browser and navigate to: `http://localhost/website/public_html/admin/init-database.php`
2. Click **"Datenbank Initialisieren"** (Initialize Database)
3. Wait for confirmation message ✓

### Step 2: Log In
1. Navigate to: `http://localhost/website/public_html/admin/login.php`
2. Enter credentials:
   - **Username**: `admin`
   - **Password**: `admin123`
3. You should now see the Admin Dashboard

### Step 3: Change Admin Password (Important!)
1. Go to **Settings** in the admin panel
2. Update your password immediately
3. Save changes

---

## 🔧 Database Setup (Alternative Method)

If the browser initialization doesn't work, you can set up manually:

### Option A: phpMyAdmin
1. Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
2. Create a new database named: `sonnenhof_cms`
3. Select the database
4. Go to **Import** tab
5. Choose and upload: `database.sql` from the project root
6. Click **Import**

### Option B: MySQL Command Line
```bash
mysql -u root -p < database.sql
```

---

## 🚪 Admin Portal URLs

| Page | URL |
|------|-----|
| Login | `http://localhost/website/public_html/admin/login.php` |
| Dashboard | `http://localhost/website/public_html/admin/dashboard.php` |
| Services | `http://localhost/website/public_html/admin/services.php` |
| Testimonials | `http://localhost/website/public_html/admin/testimonials.php` |
| Messages | `http://localhost/website/public_html/admin/messages.php` |
| Blog | `http://localhost/website/public_html/admin/blog.php` |
| Pages | `http://localhost/website/public_html/admin/pages.php` |
| Settings | `http://localhost/website/public_html/admin/settings.php` |

---

## 📝 Adding Demo Testimonials

### Method 1: Setup Page (Easiest)
1. Navigate to: `http://localhost/website/public_html/admin/setup-demo.php?token=setup_6c2e3e3e3e3e3e3e`
2. Click **"Add Demo Testimonials"**
3. Done! Carousel will show 5 demo testimonials

### Method 2: Admin Panel
1. Log in to admin panel
2. Go to **Testimonials**
3. Click **"Add New Testimonial"**
4. Fill in form:
   - **Name**: Person's name
   - **Role**: Position/relationship (e.g., "Parent")
   - **Testimonial**: The quote/feedback
   - **Image URL**: Link to person's photo
   - **Order**: Display order (0 = first)
5. Click **"Save"**

### Method 3: SQL Insert
Run in MySQL:
```sql
INSERT INTO testimonials (name, role, content, image_url, `order`, is_published) 
VALUES ('Name', 'Role', 'Testimonial text', 'https://image-url.jpg', 0, 1);
```

---

## 🔐 Default Credentials

| Field | Value |
|-------|-------|
| Username | `admin` |
| Password | `admin123` |

⚠️ **IMPORTANT**: Change these immediately after first login!

---

## 📂 File Structure

```
public_html/
├── admin/
│   ├── login.php           ← Login page (fixed ✓)
│   ├── dashboard.php       ← Admin dashboard
│   ├── testimonials.php    ← Testimonial management
│   ├── services.php        ← Service management
│   ├── init-database.php   ← Database initialization
│   ├── setup-demo.php      ← Demo data loader
│   └── ... (other admin pages)
├── includes/
│   └── config.php          ← Database connection (fixed ✓)
├── assets/
│   ├── js/
│   │   └── app.js          ← Carousel script (fixed ✓)
│   └── css/
│       └── style.css
├── api/
│   └── api.php             ← REST API
└── index.html
```

---

## ✅ Issues Fixed

- ✓ **Login path error**: Updated `login.php` to use correct config path (`../includes/config.php`)
- ✓ **Column name mismatch**: Changed all `image` references to `image_url` 
- ✓ **Redirect path**: Fixed absolute path to relative in `config.php`
- ✓ **Carousel scripts**: Updated `app.js` to use correct database column names
- ✓ **Admin forms**: All admin forms now use correct column names

---

## 🧪 Testing Checklist

- [ ] Database initialized successfully
- [ ] Can log in with `admin` / `admin123`
- [ ] Admin dashboard loads
- [ ] Can add/edit testimonials
- [ ] Carousel displays on homepage with demo data
- [ ] Password changed from default
- [ ] All admin pages accessible

---

## 📞 Troubleshooting

### "Page shows file list instead of login form"
- **Cause**: PHP not executing properly
- **Solution**: Make sure your server is configured to execute `.php` files
- **Check**: Verify Apache has `mod_php` enabled or use PHP built-in server

### "Database connection error"
- **Cause**: Wrong credentials or MySQL not running
- **Solution**: 
  - Check MySQL is running
  - Verify credentials in `includes/config.php`
  - Ensure database `sonnenhof_cms` exists

### "Can't log in"
- **Cause**: Admin user not created
- **Solution**: Run `admin/init-database.php` to create user

### "Testimonials carousel empty"
- **Cause**: No testimonials in database
- **Solution**: Use Setup Page or Admin Panel to add testimonials

---

## 🚀 Deployment Checklist

Before going live:

1. [ ] Change admin password
2. [ ] Update database credentials if using production MySQL
3. [ ] Review and update site settings in admin panel
4. [ ] Add real content (testimonials, services, etc.)
5. [ ] Test all admin functions
6. [ ] Delete `init-database.php` for security
7. [ ] Set proper file permissions on `public_html/`
8. [ ] Enable HTTPS
9. [ ] Configure backups

---

## 📧 Support

If issues persist, check:
- Error logs in your web server
- MySQL error logs
- Browser console (F12) for JavaScript errors

