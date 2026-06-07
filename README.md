# ElectroMart - eCommerce System Setup Guide

## System Overview
ElectroMart is a fully functional PHP-based ecommerce system with user authentication, product catalog, and admin dashboard.

## ✅ What's Implemented

### 1. **User Authentication**
- ✅ User Registration with validation
- ✅ Secure Login with password hashing
- ✅ Session management
- ✅ Logout functionality

### 2. **Product Management**
- ✅ Display all products with categories and prices
- ✅ Product listing on home page
- ✅ Product details (name, category, price, stock, description)
- ✅ Add to cart functionality

### 3. **Admin Dashboard**
- ✅ Session-protected dashboard (only for logged-in users)
- ✅ Real-time statistics:
  - Total Products count
  - Total Orders count
  - Total Customers count
  - Total Revenue sum
- ✅ Recent Products table with live data
- ✅ Recent Orders table with customer info
- ✅ User profile display
- ✅ Navigation menu

### 4. **Database**
- ✅ Users table with secure password storage
- ✅ Products table with full details
- ✅ Orders table linked to users
- ✅ Cart table for shopping functionality

---

## 🚀 How to Run the System

### **Step 1: Start XAMPP Services**

Open **XAMPP Control Panel** and click **Start** for:
- ✅ Apache
- ✅ MySQL

### **Step 2: Initialize Database**

1. Open your browser and go to:
   ```
   http://localhost/smart-ecommerce/setup.php
   ```

2. You should see: **"Database setup completed successfully!"**

   This script will:
   - Create the `smart_ecommerce` database
   - Create all necessary tables
   - Insert 10 sample products
   - Create a default admin user

### **Step 3: Access the Application**

Visit: `http://localhost/smart-ecommerce/`

---

## 📋 Test Credentials

After setup, use these credentials to login:

- **Email**: `admin@electromart.com`
- **Password**: `password123`

---

## 🔗 Available Pages

| Page | URL | Description |
|------|-----|-------------|
| **Home** | `/index.php` | Homepage with featured products |
| **Products** | `/products.php` | All products listing |
| **Login** | `/login.php` | User login |
| **Register** | `/register.php` | New user registration |
| **Dashboard** | `/dashboard.php` | Admin dashboard (requires login) |

---

## 📦 Sample Products Included

The system comes with 10 pre-loaded products:
1. iPhone 15 Pro - $1200
2. Samsung Galaxy S24 - $999
3. PS5 Console - $700
4. Xbox Series X - $650
5. MacBook Pro - $2200
6. Dell XPS 15 - $1800
7. AirPods Pro - $349
8. Sony WH-1000XM5 - $399
9. iPad Pro - $1199
10. Samsung Galaxy Tab - $799

---

## 🔐 Security Features

- ✅ Password hashing with PHP `password_hash()`
- ✅ SQL injection protection with `mysqli_real_escape_string()`
- ✅ Session-based authentication
- ✅ Protected dashboard (redirects to login if not authenticated)
- ✅ Input validation on registration
- ✅ XSS protection with `htmlspecialchars()`

---

## 📝 Features to Use

### **Registration**
1. Go to `/register.php`
2. Enter username, email, password (min 6 characters)
3. Confirm password
4. Click Register
5. You'll receive success message

### **Login**
1. Go to `/login.php`
2. Enter email and password
3. If correct, you'll be redirected to dashboard
4. If incorrect, error message appears

### **View Products**
1. Go to `/products.php`
2. See all products with details
3. Click "Add to Cart" (shows alert)

### **Admin Dashboard**
1. Login first
2. Go to `/dashboard.php`
3. View:
   - Total stats (Products, Orders, Customers, Revenue)
   - Recent products table
   - Recent orders table
4. Click "Logout" to exit

---

## 🛠️ File Structure

```
smart-ecommerce/
├── index.php              # Homepage
├── login.php              # Login page
├── register.php           # Registration page
├── products.php           # Products listing
├── dashboard.php          # Admin dashboard
├── logout.php             # Logout function
├── db.php                 # Database connection
├── setup.php              # Database setup
├── css/
│   └── style.css          # Styling (responsive)
├── js/
│   └── script.js          # JavaScript
└── images/                # Images folder
```

---

## 📊 Database Tables

### **users**
- id (int, auto-increment)
- username (varchar, unique)
- email (varchar, unique)
- password (varchar, hashed)
- created_at (timestamp)

### **products**
- id (int, auto-increment)
- product_name (varchar)
- category (varchar)
- price (decimal)
- description (text)
- stock (int)
- created_at (timestamp)

### **orders**
- id (int, auto-increment)
- user_id (int, foreign key)
- total_amount (decimal)
- order_date (timestamp)

### **cart**
- id (int, auto-increment)
- user_id (int, foreign key)
- product_id (int, foreign key)
- quantity (int)
- added_at (timestamp)

---

## ⚠️ Troubleshooting

### **"Connection failed" error**
- Make sure MySQL is running in XAMPP
- Check that `smart_ecommerce` database exists
- Verify credentials in `db.php` (default: root, no password)

### **"No products found" message**
- Run `http://localhost/smart-ecommerce/setup.php` again
- This will populate the products table

### **Can't login to dashboard**
- Check that you're using correct credentials
- Clear browser cookies and try again
- Make sure sessions are enabled in PHP

### **CSS not loading**
- Hard refresh browser (Ctrl+F5 or Cmd+Shift+R)
- Check that CSS file path is correct

---

## ✨ Next Steps

You can enhance this system with:
- Payment gateway integration
- Email notifications
- Product search functionality
- User reviews and ratings
- Shopping cart persistence
- Order tracking
- Admin product management
- User profile management

---

## 📞 Support

For any issues, check:
1. XAMPP Control Panel - ensure Apache & MySQL are running
2. PHP error logs in XAMPP
3. Browser console for JavaScript errors
4. Browser network tab for missing resources

---

**System Setup Complete! ✅ Happy Shopping! 🛒**
