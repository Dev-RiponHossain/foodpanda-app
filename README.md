# 🍕 Foodpanda App — SSO Multi Login System

A Laravel 12 Foodpanda application that receives **Single Sign-On (SSO)** login from Ecommerce App automatically!

> ✅ Built with Laravel 12 | PHP 8.2 | MySQL | Tailwind CSS

---


## 📖 How SSO Works

1. User logs in to **Ecommerce App**
2. Clicks **"Auto Login to Foodpanda"** button
3. Redirected to `/sso-login?token=xxx`
4. Foodpanda verifies token from **ecommerce_db**
5. User automatically logged in! ✅
6. Token deleted after use

---

## ⚙️ Requirements
- PHP 8.2+
- Composer
- MySQL
- XAMPP / Laragon

---

## 🚀 Installation

### 1. Clone the repository
```bash
git clone https://github.com/Dev-RiponHossain/foodpanda-app.git
cd foodpanda-app
```

### 2. Install dependencies
```bash
composer install
```

### 3. Environment setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure .env
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=foodpanda_db
DB_USERNAME=root
DB_PASSWORD=

ECOMMERCE_DB_HOST=127.0.0.1
ECOMMERCE_DB_PORT=3306
ECOMMERCE_DB_DATABASE=ecommerce_db
ECOMMERCE_DB_USERNAME=root
ECOMMERCE_DB_PASSWORD=
```

### 5. Create Databases
phpMyAdmin এ দুইটা database তৈরি করো:
- **ecommerce_db**
- **foodpanda_db**

### 6. Run migrations
```bash
php artisan migrate
```

### 7. Start server
```bash
php artisan serve --port=8001
```

### 8. Visit
```
http://localhost:8001
```

---

## 🔧 Tech Stack
| Technology | Purpose |
|-----------|---------|
| Laravel 12 | Backend Framework |
| PHP 8.2+ | Server Language |
| MySQL | Database |
| Laravel Breeze | Authentication |
| Tailwind CSS | UI Styling |
| Blade | Templating |

---

## 📁 Project Structure
```
foodpanda-app/
├── app/Http/Controllers/
│   ├── SsoController.php      ← SSO Token Verify & Login
│   └── ProfileController.php
├── config/
│   └── database.php           ← Ecommerce DB Connection
├── resources/views/
│   └── dashboard.blade.php    ← Dashboard UI
└── routes/
    └── web.php                ← SSO Login Route
```

---

## 🔐 Security Features
- Token verified against ecommerce_db
- Expired tokens rejected automatically
- One-time use tokens only
- Tokens auto-deleted after login
