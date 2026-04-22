# Green Garden POS - Setup Guide

## Project Overview

**Project Name:** Green Garden POS
**Type:** Simple Restaurant & Cafe POS System for DIU Course Project
**Tech Stack:** Laravel 12 + MySQL + Bootstrap

---

## Database Schema

### Tables

1. **users** - Default Laravel users table (with id, name, email, password, timestamps)
2. **categories** - Product categories
   - id, name, slug, description, status, timestamps
3. **products** - Menu products
   - id, category_id, name, slug, price, description, image, status, timestamps
4. **orders** - Customer orders
   - id, invoice_number, user_id, subtotal, tax, discount, total, payment_method, status, timestamps
5. **order_items** - Individual items in orders
   - id, order_id, product_id, quantity, unit_price, subtotal, timestamps
6. **settings** - System settings
   - id, key, value, timestamps

---

## Windows + XAMPP Installation Guide

### Step 1: Install XAMPP

1. Download XAMPP from https://www.apachefriends.org/
2. Install XAMPP with PHP 8.2+ and MySQL
3. Start Apache and MySQL services in XAMPP Control Panel

### Step 2: Setup Project Directory

1. Copy the `green-garden-pos` folder to `C:\xampp\htdocs\`
   - Path: `C:\xampp\htdocs\green-garden-pos`

### Step 3: Create MySQL Database

1. Open browser and go to http://localhost/phpmyadmin
2. Click "New" to create a new database
3. Database name: `green_garden_pos`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

### Step 4: Configure .env File

The `.env` file is already configured. Verify these settings:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=green_garden_pos
DB_USERNAME=root
DB_PASSWORD=
```

### Step 5: Install Composer Dependencies

Open Command Prompt and run:

```cmd
cd C:\xampp\htdocs\green-garden-pos
composer install --no-interaction
```

### Step 6: Generate Application Key

```cmd
php artisan key:generate
```

### Step 7: Run Migrations

```cmd
php artisan migrate
```

### Step 8: Seed Database with Sample Data

```cmd
php artisan db:seed
```

### Step 9: Create Storage Link (Optional)

```cmd
php artisan storage:link
```

### Step 10: Start Development Server

```cmd
php artisan serve
```

The application will be available at http://localhost:8000

---

## Login Credentials

| Username | Email | Password |
|----------|-------|----------|
| Admin | admin@pos.com | password |
| Cashier | cashier@pos.com | password |

---

## Running the Application

### Start MySQL and Apache

1. Open XAMPP Control Panel
2. Start Apache
3. Start MySQL

### Start Laravel Server

```cmd
cd C:\xampp\htdocs\green-garden-pos
php artisan serve
```

### Access the Application

Open browser and go to: http://localhost:8000/login

---

## Quick Start Commands Summary

```cmd
# 1. Navigate to project
cd C:\xampp\htdocs\green-garden-pos

# 2. Install dependencies
composer install

# 3. Generate key
php artisan key:generate

# 4. Create database first in phpMyAdmin!

# 5. Run migrations
php artisan migrate

# 6. Seed data
php artisan db:seed

# 7. Start server
php artisan serve
```

---

## Features Included

### 1. Authentication
- Login page
- Logout functionality
- Session management

### 2. Dashboard
- Total categories count
- Total products count
- Total orders count
- Today's sales total
- Recent orders list

### 3. Category Management
- Add new category
- Edit category
- Delete category
- Toggle status (available/unavailable)

### 4. Product Management
- Add new product with category, price, description
- Edit product
- Delete product
- Toggle status

### 5. POS (Point of Sale)
- Display products by category
- Add to cart
- Adjust quantity
- Remove items
- Apply discount
- Calculate tax
- Select payment method (Cash/Card/Mobile Banking)
- Place order

### 6. Order Management
- View all orders
- Search by invoice number
- Filter by date
- View order details
- Print receipt

### 7. Reports
- Daily sales report
- Monthly sales report
- Date range report
- Total sales amount
- Total orders count
- Detailed order list

### 8. User Management
- Add new user
- Edit user
- Delete user
- Change password

### 9. Settings
- System name
- University name
- Address
- Phone
- Currency
- Tax percentage
- Receipt footer text

---

## Project Summary

This is a complete, simple POS system designed for university course projects. It includes:

- Clean, professional green-themed Bootstrap UI
- Responsive sidebar navigation
- Complete CRUD operations for all modules
- Working cart system with quantity management
- Receipt printing functionality
- Sales reports with date filters
- Settings page for system configuration
