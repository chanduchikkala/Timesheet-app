# 🕐 Employee Timesheet System — Laravel

A full-featured Employee Attendance & Timesheet Tracking application built with **Laravel 10**.

---

## ✅ Features

### Employee
- Login with email & password
- **Check In / Check Out** with one click (tracks exact timestamp)
- **Break Start / Break End** tracking
- Live clock on dashboard
- Auto-detection of **late arrival** (grace: 15 min after 9:00 AM)
- Auto-calculation of **total hours** and **overtime**
- View personal monthly timesheet history with summary
- Add work notes to timesheets

### Admin
- Admin dashboard with live today's activity feed
- View **all employee timesheets** with powerful filters (date, month, employee, status)
- **Manually edit** any timesheet (check-in/out time, status, notes)
- **Employee management** — add, edit, activate/deactivate
- Monthly summary stats (total hours, overtime, late count)
- Department breakdown visualization

---

## 🚀 Setup Instructions

### 1. Clone / Download
```bash
git clone <your-repo>
cd employee-timesheet
```

### 2. Install PHP dependencies
```bash
composer install
```

### 3. Configure environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database:
```env
DB_DATABASE=employee_timesheet
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Create the database
```sql
CREATE DATABASE employee_timesheet;
```

### 5. Run migrations & seed demo data
```bash
php artisan migrate --seed
```

### 6. Start development server
```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## 🔑 Demo Credentials

| Role     | Email                  | Password   |
|----------|------------------------|------------|
| Admin    | admin@company.com      | password   |
| Employee | alice@company.com      | password   |
| Employee | bob@company.com        | password   |
| Employee | carol@company.com      | password   |

---

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php          # Login / Logout
│   │   ├── DashboardController.php     # Employee + Admin dashboards
│   │   ├── TimesheetController.php     # Check-in, Check-out, CRUD
│   │   └── EmployeeController.php      # Employee management (Admin)
│   ├── Middleware/
│   │   └── AdminMiddleware.php         # Admin-only route guard
│   └── Kernel.php
├── Models/
│   ├── User.php                        # Auth model with relationships
│   └── Timesheet.php                   # Core timesheet model + business logic
├── Policies/
│   └── TimesheetPolicy.php             # Authorization rules
└── Providers/
    └── AuthServiceProvider.php

database/
├── migrations/
│   ├── ..._create_users_table.php
│   └── ..._create_timesheets_table.php
└── seeders/
    └── DatabaseSeeder.php              # Admin + 5 employees + 30 days data

resources/views/
├── layouts/app.blade.php               # Main sidebar layout
├── auth/login.blade.php
├── dashboard/
│   ├── index.blade.php                 # Employee dashboard
│   └── admin.blade.php                 # Admin dashboard
├── timesheets/
│   ├── index.blade.php                 # Employee history
│   ├── edit.blade.php                  # Employee notes edit
│   ├── admin-index.blade.php           # Admin all timesheets
│   └── admin-edit.blade.php            # Admin manual edit
└── employees/
    ├── index.blade.php
    ├── create.blade.php
    ├── show.blade.php
    └── edit.blade.php

routes/web.php                          # All routes
```

---

## 🗄️ Database Schema

### `users`
| Column      | Type    | Notes                        |
|-------------|---------|------------------------------|
| id          | bigint  | Primary key                  |
| name        | string  |                              |
| email       | string  | Unique                       |
| password    | string  | Hashed                       |
| employee_id | string  | e.g. EMP-101                 |
| department  | string  |                              |
| position    | string  |                              |
| role        | enum    | `admin` or `employee`        |
| phone       | string  |                              |
| is_active   | boolean | Soft enable/disable          |

### `timesheets`
| Column           | Type     | Notes                         |
|------------------|----------|-------------------------------|
| id               | bigint   | Primary key                   |
| user_id          | bigint   | FK → users                    |
| date             | date     | Unique per user per day       |
| check_in         | datetime |                               |
| check_out        | datetime |                               |
| break_start      | datetime |                               |
| break_end        | datetime |                               |
| total_hours      | decimal  | Calculated on checkout        |
| break_duration   | decimal  | Hours                         |
| overtime_hours   | decimal  | Hours beyond 8h               |
| status           | enum     | present/absent/late/half_day/on_leave |
| is_late          | boolean  | True if >15min after 9:00 AM  |
| notes            | text     |                               |
| ip_address       | string   | For audit trail               |

---

## 🔧 Business Rules

- **Standard check-in**: 9:00 AM
- **Late threshold**: 15 minutes (i.e., checked in after 9:15 AM = late)
- **Standard workday**: 8 hours
- **Overtime**: Any hours worked beyond 8h
- **Half-day**: Checked out with less than 4 hours worked
- **Unique constraint**: One timesheet per user per date

---

## 📝 Notes for Reviewers

- All passwords are hashed with bcrypt via Laravel's built-in `Hash::make()`
- CSRF protection on all forms
- Route-level authorization via `AdminMiddleware`
- Model-level authorization via `TimesheetPolicy`
- SQL injection protection via Eloquent ORM
- `unique(['user_id', 'date'])` constraint prevents duplicate records at DB level
