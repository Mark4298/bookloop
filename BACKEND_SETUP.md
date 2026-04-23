# BookLoop Laravel Backend Setup Guide

## ✅ Configuration Status

Your `.env` file is properly configured:
- **Database**: MySQL
- **Host**: 127.0.0.1
- **Port**: 3306
- **Database**: book_exchanger
- **Username**: root
- **Password**: (empty - your local setup)

## 📋 What Has Been Set Up

### 1. Database Migrations
- ✅ `create_users_table` - User authentication
- ✅ `add_profile_pic_to_users` - User profile picture storage
- ✅ `create_books_table` - Book listings
- ✅ `create_conversations_table` - Chat conversations
- ✅ `create_messages_table` - Messages between users

### 2. Models Created
- ✅ `App\Models\User` - User authentication with Sanctum tokens
- ✅ `App\Models\Book` - Book listings
- ✅ `App\Models\Conversation` - Conversations
- ✅ `App\Models\Message` - Messages

### 3. Controllers Created
- ✅ `App\Http\Controllers\AuthController` - Registration, Login, Logout
- ✅ `App\Http\Controllers\BookController` - CRUD operations for books

### 4. API Routes
All routes are defined in `routes/api.php`:

#### Public Routes (No Authentication)
```
POST   /api/auth/register         - Register new user
POST   /api/auth/login            - Login user
GET    /api/health                - Health check
```

#### Protected Routes (Authentication Required)
```
POST   /api/auth/logout           - Logout user
GET    /api/user                  - Get current user info
POST   /api/books/create          - Create new book listing
GET    /api/books                 - Get all books (search/filter)
GET    /api/books/{id}            - Get single book details
PUT    /api/books/{id}            - Update book (only owner)
DELETE /api/books/{id}            - Delete book (only owner)
GET    /api/books/user/listed     - Get user's listed books
POST   /api/books/{id}/search     - Search books
```

## 🚀 Next Steps to Run the Backend

### 1. Install PHP Dependencies
```bash
cd book-exchanger
composer install
```

### 2. Generate Laravel Key
```bash
php artisan key:generate
```

### 3. Run Database Migrations
```bash
php artisan migrate
```

This will create all tables in your `book_exchanger` database.

### 4. Install Laravel Sanctum (API Authentication)
```bash
php artisan install:api
```

### 5. Start Development Server
```bash
php artisan serve
```

The API will run at: `http://localhost:8000`

## 📊 Database Schema

### users table
- id, name, email, password, profile_pic, email_verified_at, remember_token, timestamps

### books table
- id, user_id (FK), title, author, subject, class, college, price, description, condition, photo, status, timestamps

### conversations table
- id, book_id (FK), sender_id (FK), receiver_id (FK), timestamps
- Unique constraint: (book_id, sender_id, receiver_id)

### messages table
- id, conversation_id (FK), sender_id (FK), text, image, timestamps

## 🔐 Authentication

The backend uses **Laravel Sanctum** for API token-based authentication:

1. User registers or logs in
2. Returns authentication token
3. Token is sent in headers: `Authorization: Bearer {token}`
4. Protected routes verify token

## 📝 Example API Calls

### Register User
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "profile_pic": "base64_encoded_image_here"
  }'
```

### Login
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

### Create Book (Authenticated)
```bash
curl -X POST http://localhost:8000/api/books/create \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Introduction to Algorithms",
    "author": "Thomas H. Cormen",
    "subject": "Computer Science",
    "class": "B.Tech - 2nd Year",
    "college": "IIT Delhi",
    "price": 200,
    "description": "Comprehensive guide to algorithms",
    "condition": "Good",
    "photo": "base64_encoded_image_here"
  }'
```

## 🔄 Connecting Frontend to Backend

Update your frontend JavaScript files to use the API endpoints instead of localStorage:

Example migration from localStorage to API:
```javascript
// Before (localStorage)
let books = JSON.parse(localStorage.getItem('books')) || [];

// After (API)
async function getBooks() {
  const response = await fetch('http://localhost:8000/api/books', {
    headers: {
      'Authorization': `Bearer ${authToken}`,
      'Content-Type': 'application/json'
    }
  });
  const data = await response.json();
  return data.books;
}
```

## ⚙️ Configuration Files

- `.env` - Environment variables (DB connection, app config)
- `config/database.php` - Database configuration
- `config/auth.php` - Authentication configuration

All are pre-configured for your setup!
