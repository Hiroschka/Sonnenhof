# Quick Start Guide - Sonnenhof CMS Website

## ⚡ 5-Minute Setup

### Prerequisites
- Node.js v16+ installed ([Download](https://nodejs.org/))
- MongoDB running locally OR MongoDB Atlas account (free at https://www.mongodb.com/cloud/atlas)

### Step 1: Setup Database
**Option A - Local MongoDB:**
```bash
# Install MongoDB Community Edition
# Windows: https://docs.mongodb.com/manual/tutorial/install-mongodb-on-windows/
# Mac: brew install mongodb-community
# Linux: https://docs.mongodb.com/manual/administration/install-on-linux/

# Start MongoDB
mongod
```

**Option B - MongoDB Atlas (Cloud):**
1. Create account at https://www.mongodb.com/cloud/atlas
2. Create a cluster (free tier available)
3. Get connection string: `mongodb+srv://username:password@cluster.mongodb.net/sonnenhof-cms`

### Step 2: Install & Configure Backend

```bash
cd backend
npm install
cp .env.example .env
```

**Edit `.env` file:**
```
MONGODB_URI=mongodb://localhost:27017/sonnenhof-cms
# OR use MongoDB Atlas:
# MONGODB_URI=mongodb+srv://username:password@cluster.mongodb.net/sonnenhof-cms

JWT_SECRET=your-super-secret-key-change-this
ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD=admin123
PORT=5000
NODE_ENV=development
```

**Start Backend:**
```bash
npm run dev
```
✓ Backend running at `http://localhost:5000`

### Step 3: Install & Configure Frontend

**In a new terminal:**
```bash
cd frontend
npm install
```

**Create `.env.local` file:**
```
NEXT_PUBLIC_API_URL=http://localhost:5000
```

**Start Frontend:**
```bash
npm run dev
```
✓ Website running at `http://localhost:3000`

---

## 🚀 Now You Have:

### Public Website: `http://localhost:3000`
- Beautiful responsive homepage matching your mockup
- Hero section with services
- Contact form
- Blog section
- Testimonials

### Admin CMS: `http://localhost:3000/admin`
**Login with:**
- Email: `admin@example.com` (from your `.env`)
- Password: `admin123` (from your `.env`)

**Manage:**
- ✅ Services (add, edit, delete)
- ✅ Pages
- ✅ Blog posts
- ✅ Testimonials
- ✅ Gallery images
- ✅ Contact messages
- ✅ Site settings

### API: `http://localhost:5000/api`
All endpoints documented in main README.md

---

## 🎨 Customizing the Website

### Change Site Title & Info
Admins can update in: Admin → Settings

### Update Services
Admins can manage in: Admin → Services

### Add Blog Posts
Admins can create in: Admin → Blog

### Customize Homepage
Edit: `frontend/pages/index.jsx`
Edit: `frontend/styles/home.module.css`

---

## 📦 File Structure Quick Reference

```
website/
├── backend/              # Node.js API Server
│   ├── models/          # Database schemas
│   ├── routes/          # API endpoints
│   ├── server.js        # Main server file
│   └── .env             # Configuration (create from .env.example)
│
├── frontend/            # React/Next.js Website
│   ├── pages/           # Website pages + admin
│   ├── components/      # Reusable UI components
│   ├── styles/          # CSS modules
│   └── .env.local       # Configuration
│
├── README.md           # Full documentation
└── QUICKSTART.md       # This file
```

---

## 🔧 Troubleshooting

### Backend won't start
```bash
# Check if MongoDB is running
# Windows: mongod should be running
# Make sure .env exists and has correct MONGODB_URI

# Clear node_modules and reinstall
rm -rf node_modules
npm install
```

### Frontend can't connect to API
```bash
# Check NEXT_PUBLIC_API_URL in .env.local
# Ensure backend is running on port 5000
# Check browser console for CORS errors
```

### Login not working
```bash
# Check admin credentials in backend/.env
# Make sure MongoDB is running
# Clear browser localStorage and try again
```

### Port 3000 or 5000 already in use
```bash
# Change PORT in backend/.env to 5001
# Change API URL in frontend/.env.local to http://localhost:5001
```

---

## 📝 Next Steps

1. **Add Content**
   - Go to Admin panel
   - Add your services
   - Create testimonials
   - Write blog posts

2. **Customize Design**
   - Update colors in `frontend/styles/globals.css`
   - Modify components in `frontend/components/`
   - Edit homepage in `frontend/pages/index.jsx`

3. **Setup Production**
   - Deploy backend (Heroku, Railway, AWS)
   - Deploy frontend (Vercel, Netlify)
   - Use MongoDB Atlas for database

4. **Add Features**
   - Image uploads
   - Email notifications
   - Appointment booking
   - Multi-language support

---

## 📞 Support & Documentation

- **Full Documentation**: See `README.md`
- **API Endpoints**: See `README.md` - API Routes section
- **Backend Code**: `backend/`
- **Frontend Code**: `frontend/`

---

## 🎉 You're Ready!

Visit: `http://localhost:3000`

Admin Login: `http://localhost:3000/admin`

**Happy coding! 🚀**

---

## Environment Variables Reference

### Backend (`.env`)
```
MONGODB_URI          - MongoDB connection string
JWT_SECRET          - Secret for JWT tokens
ADMIN_EMAIL         - Admin login email
ADMIN_PASSWORD      - Admin login password
PORT                - Server port (default: 5000)
NODE_ENV            - Environment (development/production)
```

### Frontend (`.env.local`)
```
NEXT_PUBLIC_API_URL  - Backend API URL (must start with NEXT_PUBLIC_)
```

---
