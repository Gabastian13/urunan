# Community Monthly Contribution Management System (Urunan)

A complete community contribution management system built with **Laravel 12**, **Livewire**, **Volt**, and **Tailwind CSS**.

## Features

✅ **User Roles & Authentication**
- User and Admin roles with role-based access control
- Laravel Sanctum for API authentication
- Laravel Fortify for web authentication

✅ **Payment Management**
- Residents can submit monthly payments
- Admin can approve, reject, or manage payments
- Payment history tracking
- Upload proof of payment (images/PDFs)

✅ **Dashboards**
- User Dashboard: View payment history, status, and total contributions
- Admin Dashboard: Manage users, verify payments, view statistics

✅ **REST API**
- Complete RESTful API with JSON responses
- Token-based authentication
- Endpoints for users, payments, and reports

✅ **Reports & Analytics**
- Monthly and yearly payment reports
- User statistics
- Payment collection tracking
- Unpaid users list

## Tech Stack

- **Framework**: Laravel 12
- **Frontend**: Livewire + Volt (reactive components)
- **Auth**: Laravel Fortify + Sanctum
- **Database**: SQLite (easily switchable to MySQL)
- **UI**: Tailwind CSS + Flux UI components
- **API**: RESTful API with Laravel Sanctum

## Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- SQLite or MySQL

### Setup Steps

1. **Clone or navigate to the project directory**
```bash
cd C:\Users\yufan\PhpstormProjects\urunan
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Install Node dependencies**
```bash
npm install
```

4. **Environment setup**
```bash
# Copy .env.example to .env (if not already done)
copy .env.example .env

# Generate application key
php artisan key:generate
```

5. **Database setup**
The project is already configured to use SQLite. The migrations have been run and demo data has been seeded.

If you need to reset the database:
```bash
# Fresh migration with demo data
php artisan migrate:fresh --seed --seeder=DemoDataSeeder
```

6. **Build frontend assets**
```bash
# For development
npm run dev

# For production
npm run build
```

7. **Start the development server**
```bash
php artisan serve
```

The application will be available at: `http://localhost:8000`

## Demo Accounts

### Admin Account
- **Email**: admin@urunan.test
- **Password**: password
- **Access**: Full system access, user management, payment approval

### User Accounts
- **Email**: user1@urunan.test to user10@urunan.test
- **Password**: password (for all users)
- **Access**: View own payments, submit payments

## Database Schema

### Users Table
- `id`: Primary key
- `name`: User's full name
- `email`: Unique email address
- `password`: Hashed password
- `role`: 'user' or 'admin'
- `house_number`: Resident's house number
- `created_at`, `updated_at`: Timestamps

### Payments Table
- `id`: Primary key
- `user_id`: Foreign key to users
- `month`: Payment month (1-12)
- `year`: Payment year
- `amount`: Payment amount (decimal)
- `status`: 'pending', 'paid', or 'rejected'
- `payment_date`: Date of payment
- `proof_file`: Path to uploaded proof file
- `created_at`, `updated_at`: Timestamps
- **Unique constraint**: user_id, month, year (one payment per user per month)

## API Documentation

### Base URL
```
http://localhost:8000/api
```

### Authentication Endpoints

#### Register
```http
POST /api/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "house_number": "101"
}
```

#### Login
```http
POST /api/login
Content-Type: application/json

{
  "email": "admin@urunan.test",
  "password": "password"
}

Response:
{
  "message": "Login successful",
  "user": { ... },
  "token": "1|xxxxxxxxxxxxx"
}
```

#### Get Current User
```http
GET /api/me
Authorization: Bearer {token}
```

#### Logout
```http
POST /api/logout
Authorization: Bearer {token}
```

### User Management (Admin Only)

#### Get All Users
```http
GET /api/users
Authorization: Bearer {admin_token}

Query Parameters:
- role: Filter by role (user/admin)
- search: Search by name, email, or house_number
- per_page: Items per page (default: 15)
```

#### Get User by ID
```http
GET /api/users/{id}
Authorization: Bearer {token}
```

#### Create User (Admin)
```http
POST /api/users
Authorization: Bearer {admin_token}
Content-Type: application/json

{
  "name": "New User",
  "email": "newuser@example.com",
  "password": "password123",
  "role": "user",
  "house_number": "102"
}
```

#### Update User (Admin)
```http
PUT /api/users/{id}
Authorization: Bearer {admin_token}
Content-Type: application/json

{
  "name": "Updated Name",
  "house_number": "103"
}
```

#### Delete User (Admin)
```http
DELETE /api/users/{id}
Authorization: Bearer {admin_token}
```

### Payment Management

#### Get Payments
```http
GET /api/payments
Authorization: Bearer {token}

Query Parameters:
- status: Filter by status (pending/paid/rejected)
- year: Filter by year
- month: Filter by month
- user_id: Filter by user (admin only)
- per_page: Items per page (default: 15)
```

#### Create Payment
```http
POST /api/payments
Authorization: Bearer {token}
Content-Type: application/json

{
  "month": 11,
  "year": 2025,
  "amount": 50000
}

# With file upload (use multipart/form-data):
Content-Type: multipart/form-data

month: 11
year: 2025
amount: 50000
proof_file: [file]
```

#### Get Payment by ID
```http
GET /api/payments/{id}
Authorization: Bearer {token}
```

#### Update Payment
```http
PUT /api/payments/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "amount": 60000
}
```

#### Approve Payment (Admin)
```http
POST /api/payments/{id}/approve
Authorization: Bearer {admin_token}
```

#### Reject Payment (Admin)
```http
POST /api/payments/{id}/reject
Authorization: Bearer {admin_token}
```

#### Delete Payment
```http
DELETE /api/payments/{id}
Authorization: Bearer {token}
```

### Reports

#### User Statistics
```http
GET /api/reports/user-stats
Authorization: Bearer {token}

Response:
{
  "user": { ... },
  "statistics": {
    "total_paid": 150000,
    "total_payments": 3,
    "pending_payments": 1,
    "current_month_status": "paid"
  },
  "current_month_payment": { ... },
  "recent_payments": [ ... ]
}
```

#### Monthly Report (Admin)
```http
GET /api/reports/monthly?month=11&year=2025
Authorization: Bearer {admin_token}
```

#### Yearly Report (Admin)
```http
GET /api/reports/yearly?year=2025
Authorization: Bearer {admin_token}
```

#### Dashboard Statistics (Admin)
```http
GET /api/reports/dashboard
Authorization: Bearer {admin_token}
```

## Postman Collection

A complete Postman collection is available at:
```
postman/Urunan_API_Collection.json
```

**Import Instructions:**
1. Open Postman
2. Click "Import"
3. Select the `Urunan_API_Collection.json` file
4. The collection includes all endpoints with example requests
5. After login, the auth token is automatically saved to collection variables

## Web Routes

### Public Routes
- `/` - Welcome page
- `/login` - Login page
- `/register` - Registration page

### Authenticated Routes
- `/dashboard` - User/Admin dashboard (role-based)
- `/settings/profile` - User profile settings
- `/settings/password` - Change password
- `/settings/appearance` - Appearance settings
- `/settings/two-factor` - Two-factor authentication

## File Structure

```
urunan/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── AuthController.php
│   │   │       ├── UserController.php
│   │   │       ├── PaymentController.php
│   │   │       └── ReportController.php
│   │   └── Middleware/
│   │       └── EnsureUserIsAdmin.php
│   └── Models/
│       ├── User.php
│       └── Payment.php
├── database/
│   ├── migrations/
│   │   ├── 2025_11_06_032017_add_role_and_house_number_to_users_table.php
│   │   └── 2025_11_06_032032_create_payments_table.php
│   └── seeders/
│       └── DemoDataSeeder.php
├── resources/
│   └── views/
│       ├── livewire/
│       │   ├── user-dashboard.blade.php
│       │   └── admin-dashboard.blade.php
│       └── dashboard.blade.php
├── routes/
│   ├── api.php - API routes
│   └── web.php - Web routes
└── postman/
    └── Urunan_API_Collection.json
```

## Development

### Running Tests
```bash
php artisan test
```

### Code Formatting
```bash
./vendor/bin/pint
```

### Clear Cache
```bash
php artisan optimize:clear
```

## Features in Detail

### Role-Based Access Control
The system uses middleware to protect routes:
- `auth:sanctum` - Requires authentication
- `admin` - Requires admin role

### Payment Workflow
1. User submits payment with month, year, and amount
2. Payment status is set to "pending"
3. Admin reviews and approves/rejects payment
4. Approved payments are marked as "paid"
5. Users can view their payment history

### Dashboard Features

**User Dashboard:**
- Total paid amount
- Total payments count
- Pending payments count
- Current month payment status
- Payment history table

**Admin Dashboard:**
- Total users count
- Monthly collection amount
- All-time collection amount
- Paid/Unpaid/Pending counts
- Recent payments list
- Unpaid users list
- Collection rate percentage

## Security Features

- Password hashing with bcrypt
- CSRF protection
- API authentication with Sanctum tokens
- Role-based middleware
- Input validation on all endpoints
- SQL injection protection (Eloquent ORM)

## Production Deployment

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false`
3. Generate production assets: `npm run build`
4. Configure proper database (MySQL recommended)
5. Set up proper file storage
6. Configure queue workers for emails
7. Set up SSL certificate

## Troubleshooting

### Vite Manifest Not Found
```bash
npm install
npm run build
```

### Database Issues
```bash
php artisan migrate:fresh --seed --seeder=DemoDataSeeder
```

### Permission Issues
```bash
# Windows
icacls storage /grant Users:F /T
icacls bootstrap\cache /grant Users:F /T
```

## Support

For issues or questions, please check:
- Laravel Documentation: https://laravel.com/docs
- Livewire Documentation: https://livewire.laravel.com
- Volt Documentation: https://livewire.laravel.com/docs/volt

## License

This project is open-sourced software licensed under the MIT license.

---

**Built with ❤️ using Laravel 12, Livewire, and Volt**

