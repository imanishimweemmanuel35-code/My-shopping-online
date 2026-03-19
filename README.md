# E-Shopping Website

A complete e-commerce platform with separate dashboards for Admin, Seller, and Customer roles.

## Features

- **Customer Dashboard**: Browse products, place orders, track order history
- **Seller Dashboard**: Add/manage products, view orders for their products
- **Admin Dashboard**: Manage all users, products, and orders with statistics

## Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL (SQL)

## Installation Steps

1. **Install XAMPP or WAMP** (includes Apache, PHP, and MySQL)

2. **Create Database**:
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import the `complete_database.sql` file to create the complete database with all tables
   - This file includes all tables, sample data, and default users

3. **Configure Database**:
   - Edit `config.php` if needed (default settings work with XAMPP/WAMP)
   - Default database name: `eshopping`

4. **Place Files**:
   - Copy all files to `htdocs` folder (XAMPP) or `www` folder (WAMP)
   - Example: `C:\xampp\htdocs\eshopping\`

5. **Start Server**:
   - Start Apache and MySQL from XAMPP/WAMP control panel

6. **Setup Admin Account**:
   - Open browser and go to: `http://localhost/eshopping/setup_admin.php`
   - This will create/update the admin account with correct password
   - You only need to run this ONCE

7. **Access Website**:
   - Open browser and go to: `http://localhost/eshopping/`

## Default Admin Credentials

**Email**: admin@eshopping.com  
**Password**: admin123

(The password is securely hashed in the database)

## User Roles

1. **Admin**: Full access to manage users, products, and orders
2. **Seller**: Can add/manage their own products and view related orders
3. **Customer**: Can browse products and place orders

## File Structure

```
├── index.html              # Homepage
├── login.php               # Login page
├── register.php            # Registration page
├── products.php            # Products listing
├── config.php              # Database configuration
├── database.sql            # Database schema
├── logout.php              # Logout handler
├── cart_handler.php        # Cart functionality
├── admin/
│   ├── dashboard.php       # Admin dashboard
│   ├── users.php           # Manage users
│   ├── products.php        # Manage all products
│   └── orders.php          # Manage all orders
├── seller/
│   ├── dashboard.php       # Seller dashboard
│   ├── orders.php          # View orders
│   └── delete_product.php  # Delete product
├── customer/
│   └── dashboard.php       # Customer dashboard
├── css/
│   └── style.css           # Stylesheet
└── js/
    └── script.js           # JavaScript functions
```

## Usage

1. Register as a Customer or Seller
2. Login with your credentials
3. You'll be redirected to your role-specific dashboard
4. Admin can access all features using the default admin account

## Notes

- Make sure Apache and MySQL are running
- Default database credentials: root (no password)
- Change admin password after first login for security
