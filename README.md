# Trady Backend API

Laravel-based backend API for the Trady e-commerce frontend.

## Requirements

- PHP 8.2+
- Composer
- MySQL/MariaDB
- PHP MySQL extension (pdo_mysql)

## Setup

### 1. Database Setup (phpMyAdmin)

1. Open phpMyAdmin (usually http://localhost/phpmyadmin)
2. Create a new database named `trady` with:
   - Collation: `utf8mb4_unicode_ci`

### 2. Configure Environment

Update `backend/.env` with your database credentials if needed:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=trady
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Install Dependencies

```bash
cd backend
composer install
```

### 4. Run Migrations & Seeders

```bash
php artisan migrate
php artisan db:seed
```

### 5. Start the Server

```bash
php artisan serve
```

The API will be available at `http://localhost:8000/api/v1/`

## Default Users (after seeding)

| Role    | Email              | Password |
|---------|-------------------|----------|
| Admin   | admin@trady.com   | password |
| Seller  | seller@trady.com  | password |
| Customer| customer@trady.com| password |

## API Endpoints

### Public Routes

```
GET  /api/v1/products
GET  /api/v1/products/featured
GET  /api/v1/products/bestsellers
GET  /api/v1/products/{slug}
GET  /api/v1/categories
POST /api/v1/register
POST /api/v1/login
```

### Authenticated Routes (require Bearer token)

```
POST   /api/v1/logout
GET    /api/v1/user
PUT    /api/v1/user/profile
GET    /api/v1/cart
POST   /api/v1/cart/add
PUT    /api/v1/cart/{id}
DELETE /api/v1/cart/{id}
GET    /api/v1/orders
POST   /api/v1/orders
GET    /api/v1/orders/{id}
GET    /api/v1/notifications
GET    /api/v1/messages
POST   /api/v1/messages/send
GET    /api/v1/wishlists
POST   /api/v1/wishlists/add
```

### Admin Routes (require admin role)

```
GET    /api/v1/admin/dashboard/stats
CRUD   /api/v1/admin/products
CRUD   /api/v1/admin/categories
CRUD   /api/v1/admin/suppliers
CRUD   /api/v1/admin/orders
PATCH  /api/v1/admin/orders/{id}/status
CRUD   /api/v1/admin/users
```

## Authentication

Use Bearer token authentication:

```
Authorization: Bearer {token}
```

## Example API Usage

### Register

```bash
curl -X POST http://localhost:8000/api/v1/register \
  -H "Content-Type: application/json" \
  -d '{"name":"John","email":"john@example.com","password":"password","password_confirmation":"password"}'
```

### Login

```bash
curl -X POST http://localhost:8000/api/v1/login \
  -H "Content-Type: application/json" \
  -d '{"email":"customer@trady.com","password":"password"}'
```

### Get Products

```bash
curl http://localhost:8000/api/v1/products
```
