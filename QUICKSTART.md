# 🚀 BookLoop Backend - Quick Start Guide

## ✅ Your Configuration is CORRECT

Your `.env` database settings are properly configured:
```
Database: book_exchanger
Host: localhost (127.0.0.1)
Port: 3306
User: root
Password: (empty)
```

## 📋 Quick Setup (5 minutes)

### 1. Open Terminal/Command Prompt
```bash
cd d:\Book-Exchanger\book-exchanger
```

### 2. Install Dependencies (First time only)
```bash
composer install
```

### 3. Install Sanctum for API Authentication
```bash
composer require laravel/sanctum
```

### 4. Publish Sanctum Configuration
```bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

### 5. Create Database (in phpMyAdmin)
- Go to http://localhost/phpmyadmin
- Click "New"
- Database name: `book_exchanger`
- Collation: `utf8mb4_unicode_ci`
- Click "Create"

### 6. Run Migrations (Creates Tables)
```bash
php artisan migrate
```

**Expected Output:**
```
Migration table created successfully.
Migrating: 0001_01_01_000000_create_users_table
Migrated: 0001_01_01_000000_create_users_table
Migrating: 0001_01_01_000001_create_cache_table
Migrated: 0001_01_01_000001_create_cache_table
...
[All migrations complete with green checkmarks]
```

### 7. Start Development Server
```bash
php artisan serve
```

**Expected Output:**
```
Laravel development server started: http://127.0.0.1:8000
```

## 🎯 Your API is Now Running!

**Backend URL**: `http://localhost:8000`
**API Endpoint**: `http://localhost:8000/api/`

## 📱 Test API with Example Requests

### 1. Health Check (Verify server is running)
```bash
curl http://localhost:8000/api/health
```

**Response:**
```json
{
  "status": "ok",
  "message": "BookLoop API is running"
}
```

### 2. Register a User
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123"
  }'
```

**Expected Response:**
```json
{
  "status": "success",
  "message": "User registered successfully",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  },
  "token": "1|abc123xyz..."
}
```

**Save the token for authenticated requests!**

### 3. Login with User
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

### 4. Create Book Listing (with token)
```bash
curl -X POST http://localhost:8000/api/books/create \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Introduction to Algorithms",
    "author": "Thomas H. Cormen",
    "subject": "Computer Science",
    "class": "B.Tech - 2nd Year",
    "college": "IIT Delhi",
    "price": 200,
    "description": "Comprehensive guide to algorithms with examples",
    "condition": "Good",
    "photo": "base64_encoded_image_string_here"
  }'
```

### 5. Get All Books
```bash
curl http://localhost:8000/api/books
```

## 🗄️ Verify Database Tables Created

In phpMyAdmin, check that these tables exist:
- [ ] users
- [ ] books
- [ ] conversations
- [ ] messages
- [ ] cache
- [ ] jobs
- [ ] sessions

## 🔑 API Endpoints Summary

### Public (No token needed)
```
POST   /api/auth/register    → Register new user
POST   /api/auth/login       → Login
GET    /api/health           → Check if API is running
```

### Protected (Token required)
```
POST   /api/auth/logout          → Logout
GET    /api/user                 → Get your info
POST   /api/books/create         → List new book
GET    /api/books                → Search/browse books
GET    /api/books/{id}           → Get book details
PUT    /api/books/{id}           → Update your book
DELETE /api/books/{id}           → Delete your book
GET    /api/books/user/listed    → Get your listings
```

## 🛠️ Troubleshooting

### Error: "Connection refused" (Cannot connect to database)
**Solution:**
1. Start MySQL/phpMyAdmin
2. Check DB credentials in `.env`
3. Create `book_exchanger` database in phpMyAdmin

### Error: "Base table or view not found"
**Solution:**
```bash
php artisan migrate:fresh  # This will drop and recreate tables
php artisan migrate        # Run migrations
```

### Error: "SQLSTATE[42P01]"
**Solution:**
Make sure you've created the database:
```bash
php artisan migrate --seed
```

## 📚 Full Documentation

For more details, read:
- `BACKEND_SETUP.md` - Complete backend documentation
- `CONFIGURATION_VERIFIED.md` - Configuration details
- `README.md` - Full project overview

## 🎉 Success!

Once the API is running at `http://localhost:8000`, you have:

✅ **Database**: Connected and ready to store users and books
✅ **Authentication**: User registration and login working
✅ **API**: RESTful endpoints for all operations
✅ **Storage**: User credentials safely hashed and stored

## 📝 User Data Storage

When users register through your API:

1. **Name** → Stored in `users.name`
2. **Email** → Stored in `users.email`
3. **Password** → Hashed and stored in `users.password`
4. **Profile Picture** → Base64 stored in `users.profile_pic`
5. **Created Date** → Auto-stored in `users.created_at`

All data is stored securely in the MySQL database!

---

## 🚀 Next: Connect Your Frontend

Once the backend is running, update your frontend JavaScript to:
1. Replace localStorage with API calls
2. Use `/api/` endpoints instead of local storage
3. Include authentication tokens in headers

Example:
```javascript
const token = localStorage.getItem('api_token');
const response = await fetch('http://localhost:8000/api/books', {
  headers: {
    'Authorization': `Bearer ${token}`,
    'Content-Type': 'application/json'
  }
});
```

---

**Happy coding! 🎉📚**
