# Infinity Academy ERP

A multi-branch management system for English language training centers, built with Laravel 12.

It covers the full student lifecycle in one place: lead follow-up → placement test → registration and payment → scheduling → attendance → teacher reports → renewal. Each branch's data is isolated from the others.

---

## Features

| Module | Used by | What it does |
|---|---|---|
| Leads | Customer Service, CS Leader | Private follow-up lists, auto-release to public after 4 days, auto-archive after 30 days, call log and status history |
| Registration | Customer Service | Placement test, course/level selection, server-side pricing with offers and discounts, payment plans, materials |
| Sales | Customer Service, CS Leader | Per-CS targets, revenue per day/patch, conversion, material revenue split |
| Outstanding balances | CS, Student Care, Admin | Installment tracking, automatic restriction on overdue payments, admin overrides |
| Student Care | Student Care | Patches (rounds), course instances, teacher assignment, waiting lists, attendance supervision, postponements, retention |
| Teacher | Teacher | Patch schedule, assigned courses, attendance within a time window, end-of-course reports |
| Admin | Admin | Branches, employees, roles and permissions, courses/levels/sublevels, bundles and packages, offers, payment policy, test fees, rooms, time slots, installment and refund approvals, report approvals, audit log |
| Notifications | All staff | In-app real-time notifications via Laravel Reverb |

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 12, PHP 8.2+ |
| Database | MariaDB / MySQL (InnoDB) |
| Frontend | Blade, vanilla JavaScript, Tailwind CSS (Vite) |
| Real-time | Laravel Reverb + Laravel Echo |
| PDF | barryvdh/laravel-dompdf |
| Spreadsheets | maatwebsite/excel |
| Money | brick/money |
| Auth scaffolding | Laravel Breeze |

Timezone is set to `Africa/Cairo` in `config/app.php`.

---

## Requirements

- PHP 8.2+ with `pdo_mysql`, `mbstring`, `gd`, `zip`, `intl`, `bcmath`
- Composer 2
- Node.js 20+ and npm
- MariaDB 10.6+ or MySQL 8+

---

## Local Setup

```bash
git clone https://github.com/MernaTera/Infinity-Academy.git
cd Infinity-Academy

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Edit `.env` for MySQL/MariaDB:

```env
APP_NAME="Infinity Academy"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=infinity_academy
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database
BROADCAST_CONNECTION=reverb

REVERB_APP_ID=
REVERB_APP_KEY=
REVERB_APP_SECRET=
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

Create the database, then migrate and seed:

```bash
php artisan migrate
php artisan db:seed
```

Run everything (server, queue, logs, Vite) in one command:

```bash
composer run dev
```

Start Reverb in a separate terminal if you want live notifications:

```bash
php artisan reverb:start
```

To run the scheduler locally:

```bash
php artisan schedule:work
```

> `php artisan db:seed` loads **demo data** (leads, students, enrollments, transactions) and a default admin account. Use it for local development only. Change the seeded admin password immediately in any shared environment.

---

## Production Deployment

```bash
php artisan down
git pull origin main
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
php artisan up
```

Production rules:

- **Back up the database before every `migrate`.**
- **Never run `migrate:fresh`, `db:refresh` or `db:seed` on production.** Only the Auth seeders (roles, modules, permissions) may be run, and only when new permissions are added:
  ```bash
  php artisan db:seed --class="Database\Seeders\Auth\PermissionSeeder" --force
  php artisan db:seed --class="Database\Seeders\Auth\RolePermissionSeeder" --force
  ```
- `.env` must have `APP_ENV=production` and `APP_DEBUG=false`.
- Linux filenames are case-sensitive. A class name must match its file name exactly.

Processes that must stay running on the server:

```cron
* * * * * cd /path/to/site && php artisan schedule:run >> /dev/null 2>&1
```

```ini
[program:infinity-queue]
command=php /path/to/site/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
stdout_logfile=/path/to/site/storage/logs/queue.log

[program:infinity-reverb]
command=php /path/to/site/artisan reverb:start
autostart=true
autorestart=true
user=www-data
stdout_logfile=/path/to/site/storage/logs/reverb.log
```

After deploying code changes, restart the queue worker so it loads the new code:

```bash
php artisan queue:restart
```

---

## Scheduled Jobs

Defined in `routes/console.php`.

| Job | Frequency | Purpose |
|---|---|---|
| `LeadService::releaseExpiredLeads` | Every minute | Private leads untouched for 4 days become public |
| `LeadService::archiveOldLeads` | Every minute | Leads inactive for 30 days are archived |
| `sessions:complete-past` | Every 5 minutes | Marks ended sessions Completed and cascades course completion |
| `packages:process` | Every 5 minutes | Moves package students to their next level; re-enrolls absence-dropped students |
| `outstanding:process` | Hourly | Marks overdue installments and restricts enrollments |
| `reports:check-deadlines` | Hourly | Reminds teachers about report deadlines |
| `patches:update-statuses` | Daily 00:01 | Activates and closes patches and courses by date |
| `postponements:expire` | Disabled | Kept off intentionally; expiry is handled manually by Student Care |

---

## Project Structure

```text
app/
├── Console/Commands/        Scheduled commands
├── Events/                  Broadcast events (NotificationCreated, WaitingListUpdated)
├── Http/
│   ├── Controllers/         CS & Student Care controllers
│   │   ├── Admin/           Admin panel controllers
│   │   └── Teacher/         Teacher controllers
│   └── Middleware/          CheckPermission, EnsureCsLeader, HandleSessionExpiry
├── Models/
│   ├── Academic/            CourseTemplate, Level, Sublevel, Patch, CourseInstance, CourseSession, Room, TimeSlot…
│   ├── Attendance/
│   ├── Auth/                User, Role, Module, Permission
│   ├── Concerns/            BelongsToBranch trait
│   ├── Core/                Branch
│   ├── Enrollment/          Enrollment, WaitingList, Postponement, PlacementTest, RestrictionLog…
│   ├── Finance/             FinancialTransaction, InstallmentSchedule, RevenueSplit, PaymentPlan, Offer…
│   ├── HR/                  Employee, Teacher, TeacherAvailability, ContractType
│   ├── Leads/               Lead, LeadCallLog, LeadHistory
│   ├── Notifications/
│   ├── Reports/             Report, ReportScore
│   ├── Student/             Student, StudentPhone
│   └── System/              AuditLog
├── Observers/               AuditObserver
├── Services/                Business logic (Registration, Pricing, Balance, Scheduling, StudentCare…)
└── Support/                 BranchContext and shared helpers

resources/views/
├── admin/  student-care/  teacher/
├── leads/  registration/  outstanding/  sales/
└── layouts/  partials/  components/
```

---

## Roles and Permissions

| Role | Scope |
|---|---|
| Admin | Full access across the branch; configuration, approvals, overrides |
| CS Leader | All Customer Service features plus read-only view of every CS's data |
| Customer Service | Leads, placement tests, registration, payment entry, refund requests |
| Student Care | Patches, course instances, assignments, attendance supervision, postponements, retention |
| Teacher | Own schedule, courses, attendance and reports |
| Student | Reserved for the future student portal |

Permissions are stored in `role`, `module`, `permission` and `role_permission`.

```php
Route::get('/leads', [LeadController::class, 'index'])->middleware('permission:leads.view');
```

```blade
@cando('leads.create')
    <a href="{{ route('leads.create') }}">New Lead</a>
@endcando
```

Admin passes every `canDo()` check.

---

## Branch Isolation

Branch-owned models use the `BelongsToBranch` trait:

- A global scope named `branch` filters every query to the logged-in employee's branch.
- `branch_id` is filled automatically on create.
- The current branch is resolved by `App\Support\BranchContext`.

```php
Enrollment::withoutGlobalScope('branch')->where(...);
Enrollment::acrossAllBranches()->where(...);
```

`DB::table()` queries bypass the scope, so they must filter by `branch_id` manually.

---

## Core Business Rules

- **Enrollment is the centre of the data model.** Transactions, installments, attendance, restrictions, postponements and reports all belong to an enrollment, never directly to a student.
- **Prices are frozen** in `enrollment.final_price` at registration and are always computed server-side by `PricingService`.
- **Revenue belongs to the CS who created the enrollment** (`created_by_cs_id`), not the lead owner.
- **Course balance queries must filter** `transaction_category = 'Course'` so material and test fees are not counted against the course price.
- **Overdue installments restrict the enrollment** automatically; a manual admin restriction is only lifted by an admin.
- **Teaching days are fixed pairs:** Sat/Tue, Sun/Wed, Mon/Thu. Friday is off.
- **Attendance** can be taken by the teacher only within the first 20 minutes of a session.
- **Group:** the third absence cancels the enrollment. **Private:** attendance deducts bundle hours; zero hours restricts the enrollment until renewal.
- **Cancelled enrollments** are excluded from all student lists and seat counts.

---

## Development Conventions

- Business logic goes in `app/Services`, not in controllers or views.
- Get the current employee with:
  ```php
  $employee = Employee::where('user_id', auth()->id())->first();
  ```
- AJAX requests must send `Accept: application/json` so validation errors return JSON.
- New front-end code uses vanilla JavaScript.
- Fix bugs at the layer where they happen (model, service, controller), not by hiding them in the view.
- Test anything that touches money, attendance or enrollment status against a copy of production data before deploying.

---

## Useful Commands

```bash
php artisan schedule:list
php artisan queue:failed
php artisan queue:retry all
php artisan optimize:clear
php artisan route:list --path=admin
php artisan pail
```

---

## Author

Developed by **Merna Tera** — Full Stack Developer.