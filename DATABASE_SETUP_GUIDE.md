# Database Setup Guide - E-Shopping Website

## Quick Setup (3 Steps)

### Step 1: Import Database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click "New" to create a database (or it will be created automatically)
3. Click "Import" tab
4. Choose file: `complete_database.sql`
5. Click "Go" button
6. Wait for success message

### Step 2: Verify Installation
Run this URL in your browser:
```
http://localhost/eshopping/verify_database.php
```

This will show you:
- All tables created successfully
- Column structure for each table
- Data counts

### Step 3: Setup Users (Optional)
If you need to reset or create test users:
```
http://localhost/eshopping/setup_test_users.php
```

## Database Information

**Database Name:** `eshopping`

**Tables Created:**
1. `users` - User accounts (admin, seller, customer)
2. `products` - Product listings with images
3. `orders` - Customer orders
4. `order_items` - Items in each order
5. `comments` - Product reviews and ratings
6. `cart` - Shopping cart items
7. `categories` - Product categories

## Default Login Accounts

After importing the database, you can login with:

**Admin Account:**
- Email: `admin@eshopping.com`
- Password: `admin123`

**Seller Account:**
- Email: `seller@test.com`
- Password: `seller123`

**Customer Account:**
- Email: `customer@test.com`
- Password: `customer123`

## Troubleshooting

### Problem: "Database does not exist"
**Solution:** Import `complete_database.sql` in phpMyAdmin

### Problem: "Table doesn't exist"
**Solution:** Re-import `complete_database.sql` (it will recreate all tables)

### Problem: "Cannot login" or "Invalid password"
**Solution:** 
1. Run `http://localhost/eshopping/fix_passwords.php`
2. This will reset all passwords with fresh hashes
3. Try logging in again with the credentials shown

### Problem: "Connection failed"
**Solution:** 
1. Check if Apache and MySQL are running in XAMPP/WAMP
2. Verify database name is `eshopping` in `config.php`

## Testing Your Setup

1. **Test Connection:**
   ```
   http://localhost/eshopping/test_connection.php
   ```

2. **Verify Database:**
   ```
   http://localhost/eshopping/verify_database.php
   ```

3. **Login:**
   ```
   http://localhost/eshopping/login.php
   ```

## Database Configuration

The database connection is configured in `config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'eshopping');
```

If you need to change these settings, edit the `config.php` file.

## Complete!

Your database is now set up and ready to use. You can start using the e-shopping website!
