# Community Contribution System - Quick Start Guide

## ✅ System Setup Complete!

Your Community Monthly Contribution Management System has been successfully set up with:

### What's Been Configured:

1. **Database Schema**
   - Users table with role and house_number fields
   - Payments table with full payment tracking
   - Migrations executed successfully

2. **Demo Data Seeded**
   - ✅ Admin account: admin@urunan.test / password
   - ✅ 10 user accounts: user1@urunan.test to user10@urunan.test / password
   - ✅ Payment history for the last 3 months

3. **API Endpoints Ready**
   - Authentication (register, login, logout)
   - User management (CRUD operations)
   - Payment management (create, update, approve, reject)
   - Reports (user stats, monthly, yearly, dashboard)

4. **Livewire Components Created**
   - User Dashboard (payment history, statistics)
   - Admin Dashboard (user management, payment approval)

5. **Middleware & Security**
   - Admin role middleware configured
   - Laravel Sanctum for API authentication
   - Role-based access control

## 🚀 Next Steps to Run the Application:

### 1. Build Frontend Assets

Run ONE of these commands:

**Option A: Development Mode (with hot reload)**
```bash
npm run dev
```

**Option B: Production Build**
```bash
npm run build
```

### 2. Start the Laravel Server

In a new terminal:
```bash
php artisan serve
```

### 3. Access the Application

- **Web Interface**: http://localhost:8000
- **API Base URL**: http://localhost:8000/api

## 🔐 Login Credentials

### Admin Access
- Email: `admin@urunan.test`
- Password: `password`
- Features: Full system access, manage all users, approve payments

### Regular Users
- Email: `user1@urunan.test` to `user10@urunan.test`
- Password: `password` (for all)
- Features: View own payments, submit new payments

## 🧪 Testing the API

### Quick API Test with cURL:

**1. Login and Get Token**
```bash
curl -X POST http://localhost:8000/api/login ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"admin@urunan.test\",\"password\":\"password\"}"
```

**2. Get Dashboard Stats (use token from step 1)**
```bash
curl -X GET http://localhost:8000/api/reports/dashboard ^
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### Using Postman:

1. Import the collection: `postman/Urunan_API_Collection.json`
2. Use the "Login" request to get your token
3. The token is automatically saved for subsequent requests
4. Test all endpoints easily!

## 📊 What You Can Do Now:

### As Admin:
- View system-wide statistics on dashboard
- See all users and their payment status
- Approve or reject pending payments
- Create/edit/delete users
- Generate monthly and yearly reports
- View unpaid users list

### As User:
- View your payment history
- See current month payment status
- Submit new monthly payments
- Track total contributions
- Upload payment proof

## 🔧 Troubleshooting

### If you see "Vite manifest not found":
```bash
npm install
npm run build
```

### Reset database with fresh data:
```bash
php artisan migrate:fresh --seed --seeder=DemoDataSeeder
```

### Clear all caches:
```bash
php artisan optimize:clear
```

## 📁 Key Files Created:

**Models:**
- `app/Models/User.php` - User model with role methods
- `app/Models/Payment.php` - Payment model with scopes

**Controllers:**
- `app/Http/Controllers/Api/AuthController.php` - Authentication
- `app/Http/Controllers/Api/UserController.php` - User management
- `app/Http/Controllers/Api/PaymentController.php` - Payment CRUD
- `app/Http/Controllers/Api/ReportController.php` - Reports & analytics

**Middleware:**
- `app/Http/Middleware/EnsureUserIsAdmin.php` - Admin access control

**Migrations:**
- `database/migrations/2025_11_06_032017_add_role_and_house_number_to_users_table.php`
- `database/migrations/2025_11_06_032032_create_payments_table.php`

**Livewire Components:**
- `resources/views/livewire/user-dashboard.blade.php` - User interface
- `resources/views/livewire/admin-dashboard.blade.php` - Admin interface

**Routes:**
- `routes/api.php` - All API endpoints configured
- `routes/web.php` - Web routes with authentication

**Testing:**
- `postman/Urunan_API_Collection.json` - Complete API collection

## 🎯 Feature Checklist:

- ✅ User registration and authentication
- ✅ Role-based access control (user/admin)
- ✅ Payment submission with month/year tracking
- ✅ Payment approval workflow
- ✅ File upload for payment proof
- ✅ User and admin dashboards
- ✅ Payment history tracking
- ✅ Monthly and yearly reports
- ✅ RESTful API with Sanctum authentication
- ✅ Livewire + Volt reactive components
- ✅ Tailwind CSS styling
- ✅ Database migrations and seeders
- ✅ Postman collection for API testing

## 📖 Full Documentation

See `README.md` for complete API documentation, database schema, and detailed usage instructions.

## 🎉 Ready to Go!

Your system is fully configured and ready to use. Just run:

1. `npm run build` (or `npm run dev`)
2. `php artisan serve`
3. Navigate to http://localhost:8000
4. Login with admin@urunan.test / password

Enjoy your Community Contribution Management System! 🏘️💰

