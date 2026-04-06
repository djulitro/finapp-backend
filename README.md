<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## finapp-backend

Backend of **finapp** — a personal finance app based on **pay-cycle logic** (not calendar months), built with Laravel 12 + Clean Architecture + Docker.

---

## 🏗️ Stack

| Layer | Technology |
|-------|-----------|
| Framework | Laravel 12 |
| Database | MySQL 8 |
| Auth | Laravel Sanctum |
| Containers | Docker + docker-compose |
| Architecture | Clean Architecture |
| API | RESTful JSON |

---

## 🚀 Quick Start (Docker)

```bash
# 1. Copy env
cp .env.example .env

# 2. Start containers
docker-compose up -d

# 3. Enter the app container
docker exec -it finapp_app bash

# 4. Install dependencies
composer install

# 5. Generate key
php artisan key:generate

# 6. Run migrations
php artisan migrate

# 7. Seed demo data
php artisan db:seed

# Access: http://localhost:8000
```

---

## 🧠 Business Logic Summary

### Financial Cycles
- Every income creates a new **Cycle** — independent, no mixing of money
- If income lands Mon/Tue → cycle starts same day (that Monday)
- If income lands Wed or later → cycle starts **next Monday**
- Cycles have **4 or 5 complete weeks** (Mon–Sun)

### 50 / 30 / 20 Rule
- **50%** → needs (fixed recurring expenses like rent, utilities)
- **30%** → wants (weekly spending + fixed wants like Netflix)
- **20%** → savings

### Wants Budget
```
wants_available = 30% income - fixed_wants_expenses
weekly_budget   = wants_available / number_of_weeks
```

### Needs Remaining Allocation
Users can manually allocate the surplus from needs (50%) to:
- `savings` → auto-creates a savings deposit
- `wants`   → adds extra to wants pool

### Savings
Transaction-based ledger (deposits / withdrawals). Balance = `sum(deposits) - sum(withdrawals)`.

### Expense Status
Recurring expenses have `pending | paid` status **per cycle** — visual only, does not affect calculations.

---

## 📡 API Endpoints

### Auth
| Method | Path | Description |
|--------|------|-------------|
| POST | `/api/auth/register` | Register |
| POST | `/api/auth/login` | Login → returns Sanctum token |
| POST | `/api/auth/logout` | Logout |
| GET | `/api/auth/me` | Current user |

### Cycles
| Method | Path | Description |
|--------|------|-------------|
| GET | `/api/cycles` | List all cycles |
| POST | `/api/cycles` | Create cycle (auto-generates weeks) |
| GET | `/api/cycles/{id}` | Get cycle |
| GET | `/api/cycles/{id}/budget` | Full budget distribution snapshot |

### Weeks
| Method | Path | Description |
|--------|------|-------------|
| GET | `/api/cycles/{id}/weeks` | Weeks of a cycle |
| PATCH | `/api/weeks/{id}` | Adjust week budget |

### Transactions
| Method | Path | Description |
|--------|------|-------------|
| POST | `/api/transactions` | Register daily expense |
| GET | `/api/weeks/{id}/transactions` | Transactions in a week |

### Recurring Expenses
| Method | Path | Description |
|--------|------|-------------|
| GET | `/api/expenses` | List all |
| POST | `/api/expenses` | Create |
| PUT | `/api/expenses/{id}` | Update |
| DELETE | `/api/expenses/{id}` | Delete |
| PATCH | `/api/expenses/{id}/mark-paid` | Mark as paid for a cycle |

### Savings
| Method | Path | Description |
|--------|------|-------------|
| GET | `/api/savings` | List + balance |
| POST | `/api/savings` | Deposit or withdrawal |

### Allocations
| Method | Path | Description |
|--------|------|-------------|
| POST | `/api/cycles/{id}/allocations` | Allocate needs_remaining to savings or wants |

---

## 🗂️ Project Structure

```
app/
├── Domain/                  # Core business logic (no Laravel deps)
│   ├── Entities/            # Cycle, Week, Transaction, etc.
│   ├── ValueObjects/        # Money, CycleStatus, ExpenseStatus, etc.
│   └── Repositories/        # Interfaces only
│
├── Application/             # Use cases orchestrating domain
│   ├── DTOs/
│   ├── Services/            # CycleCalculatorService, WeekGeneratorService
│   └── UseCases/
│       ├── Cycle/
│       ├── Week/
│       ├── Transaction/
│       ├── RecurringExpense/
│       ├── Savings/
│       ├── Allocation/
│       └── Budget/
│
├── Infrastructure/          # Eloquent models + repo implementations
│   ├── Models/
│   └── Repositories/
│
└── Http/                    # Controllers, FormRequests, Resources
    ├── Controllers/Api/
    ├── Requests/
    └── Resources/
```

---

## 🌱 Demo Credentials

After seeding:
- **Email:** `demo@finapp.test`
- **Password:** `password`

---

## 🔑 Auth

All protected endpoints require:
```
Authorization: Bearer <token>
```
 Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
