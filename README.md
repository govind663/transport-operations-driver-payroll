<p align="center">
    <img src="https://mastermindtravels.net/wp-content/uploads/2025/07/logo-300x88.png" width="300" alt="Mastermind Travels Logo">
</p>

<h1 align="center">🚗 DriveFlow ERP</h1>

<p align="center">
    <strong>Transport Operations & Driver Payroll Management System</strong>
</p>

<p align="center">
    A centralized transport CRM/ERP for travel requests, driver and vehicle allocation,
    duty execution, working sheets, attendance, allowances, expenses and payroll.
</p>

<p align="center">
    <a href="https://transport.mastermindtravels.net/"><strong>🌐 Live CRM — Mastermind Travels</strong></a>
</p>

<p align="center">
    <img src="https://img.shields.io/badge/Status-Completed%20%7C%20Live-success">
    <img src="https://img.shields.io/badge/Client-Mastermind%20Travels-blue">
    <img src="https://img.shields.io/badge/Framework-Laravel-red">
    <img src="https://img.shields.io/badge/Backend-PHP-777BB4">
    <img src="https://img.shields.io/badge/Database-MySQL-4479A1">
    <img src="https://img.shields.io/badge/Architecture-MVC%20%7C%20CRM%20%7C%20ERP-blueviolet">
    <img src="https://img.shields.io/badge/License-Private-lightgrey">
</p>

---

# 📖 About Project

**DriveFlow ERP** is a web-based Transport Operations & Driver Payroll Management System developed to digitize and coordinate the operational and payroll activities of a transport service provider.

The application brings transport requests, client and fleet records, driver allocation, duty execution, working-sheet calculations, attendance, allowances, expenses, advances and monthly salary processing into one centralized system.

The operational lifecycle begins when a travel requirement is recorded. The request can then be reviewed, assigned to a driver and vehicle, tracked through a duty slip, and followed by working-sheet preparation and review. Attendance and duty-linked financial entries provide supporting information for monthly salary processing. Salary processing records retain earnings, deductions, approval/payment details and salary-slip information.

The project is deployed for **Mastermind Travels** and the client is actively using the live CRM.

## 🌐 Live Application

| Detail | Information |
|---|---|
| Product | DriveFlow ERP |
| Client | Mastermind Travels |
| Live CRM | https://transport.mastermindtravels.net/ |
| Project status | Completed and deployed |
| Usage status | Client actively working on the live CRM |
| Repository | https://github.com/govind663/transport-operations-driver-payroll |

> **Documentation note:** This README describes the business workflow and database structure represented by the supplied `transportops` SQL dump and the project details provided by the developer. Where an implementation detail cannot be established from the SQL schema alone (for example, exact route permissions, validation rules, or a calculation formula), it is identified as application-code-dependent rather than assumed.

---

# 🎯 Business Objectives

DriveFlow ERP is intended to provide a structured digital process for transport operations and driver payroll.

- Digitize client travel requests and trip information.
- Maintain centralized client, driver and vehicle records.
- Coordinate duty assignments and resource allocation.
- Track duty execution through duty slips.
- Record opening/closing meter readings, kilometres and duty hours.
- Prepare and review working sheets.
- Maintain driver attendance and working-time information.
- Record duty-linked allowances, expenses and advances.
- Support monthly salary processing and salary-slip records.
- Track operational and payroll status changes.
- Reduce scattered paperwork and duplicate manual records.
- Improve visibility across operations and accounts workflows.

---

# 🏢 Business Workflow

The following diagram describes the high-level process represented by the database entities and status fields.

```text
┌───────────────────────────────┐
│      Client / Trip Need       │
└───────────────┬───────────────┘
                ▼
┌───────────────────────────────┐
│       Travel Request          │
│ Request details, dates, route  │
│ pickup, drop and instructions │
└───────────────┬───────────────┘
                ▼
┌───────────────────────────────┐
│    Review & Request Status    │
│ Pending / Approved / Rejected │
│ Assigned / Completed          │
└───────────────┬───────────────┘
                ▼
┌───────────────────────────────┐
│       Duty Assignment         │
│ Select driver and vehicle     │
│ reporting time and location   │
└───────────────┬───────────────┘
                ▼
┌───────────────────────────────┐
│          Duty Slip            │
│ Open → Started → Completed    │
│ Time, meter, route, documents  │
└───────────────┬───────────────┘
                ▼
┌───────────────────────────────┐
│        Working Sheet          │
│ KM, hours, OT, base amount,   │
│ allowances, expenses, total   │
└───────────────┬───────────────┘
                ▼
┌───────────────────────────────┐
│   Attendance & Adjustments    │
│ Allowances / Expenses /       │
│ Advances / Other entries      │
└───────────────┬───────────────┘
                ▼
┌───────────────────────────────┐
│    Monthly Salary Processing  │
│ Earnings, deductions, gross,  │
│ net salary and approval       │
└───────────────┬───────────────┘
                ▼
┌───────────────────────────────┐
│ Salary Slip & Payment Record  │
└───────────────────────────────┘
```

---

# 🚘 Driver Categories

The supplied database stores the driver's type in `drivers.driver_type`. The values represented in the schema are:

## Fixed Duty Driver

- Stored as `fixed_duty`.
- The driver record includes a monthly gross salary field.
- Fixed-duty payroll details should be interpreted according to the application's salary-processing logic.

## General Duty Driver

- Stored as `general_duty`.
- Duty and working-sheet records can capture operational activity for the driver.
- The exact rate and salary rules are defined by the application and configured business data.

> The original project notes used the terms “Floating Driver” and “Fixed Driver”. The SQL dump specifically confirms `fixed_duty` and `general_duty`; therefore this documentation uses the database values to avoid incorrectly equating “floating” with a stored enum value.

---

# 📦 Modules

## Phase 1 — System Foundation & User Access

The database includes user, session, password-reset and activity-history structures.

- User accounts
- Role identification
- User sessions
- Password reset token storage
- User activity/history records
- User profile and account-related fields
- Application dashboard and navigation (as implemented in the application)

### User Roles

| Role | Main business responsibility |
|---|---|
| Admin | Overall system administration and master-data oversight |
| Operations | Travel request coordination, driver/vehicle assignment and duty operations |
| Accountant | Working-sheet financial review, salary processing and payment-related records |
| Driver | Driver-side operational records and assigned-duty interaction, as enabled by the application |

The SQL data includes role names `admin`, `operations`, `accountant` and `driver`. Exact permissions for each screen/action are controlled by application code and should be checked in the authorization implementation.

## Phase 2 — Master Data Management

### Client Management

Database table: `clients`

Client records provide the customer/company reference used by transport operations. The schema includes client identity and contact/business information fields.

### Driver Management

Database table: `drivers`

Driver information includes profile and employment-related data, driver type, licence/document details and other driver record fields.

### Vehicle Management

Database tables:

- `vehicle_categories`
- `vehicle_types`
- `vehicle_management`
- `vehicle_prices`

These tables separate vehicle classification, vehicle type, vehicle records and vehicle pricing information.

### Allowance Master

Database table: `allowances`

The allowance master stores:

- Allowance code
- Allowance name
- Description
- Amount/rate
- Calculation type
- Active/inactive status

Calculation types in the SQL schema:

- `fixed`
- `per_day`
- `per_km`
- `per_hour`

### Expense Master

Database table: `expenses`

The expense master defines expense items that can be recorded against driver/duty expense entries.

## Phase 3 — Transport Operations

### Travel Request Management

Database table: `travel_requests`

A travel request stores trip requirements and reference information. The schema contains fields for request number, client/requester details, trip dates and times, route/pickup/drop/release information, passenger/trip instructions, vehicle requirements and request status.

**Request status values:**

- `pending`
- `approved`
- `rejected`
- `assigned`
- `completed`
- `cancelled`

### Duty Assignment

Database table: `duty_assignments`

A duty assignment connects a travel request with operational resources such as a driver and vehicle. Assignment details include assignment reference, reporting information, dates/times and remarks.

**Assignment status values:**

- `pending`
- `assigned`
- `accepted`
- `rejected`
- `started`
- `completed`
- `cancelled`

### Duty Slip Management

Database table: `duty_slips`

The duty slip is the operational execution record. Its schema supports links to assignment, driver, vehicle and vehicle type, plus duty dates, pickup/drop information, time and meter-related data, remarks and uploaded slip images.

**Duty-slip status values:**

- `open`
- `started`
- `completed`
- `cancelled`

Typical operational sequence:

1. Create or open a duty slip for an assignment.
2. Record duty start information.
3. Capture opening meter and relevant time details.
4. Record route and execution details.
5. Capture closing meter and end time.
6. Verify distance and duty information.
7. Complete the duty slip.

### Working Sheet Management

Database table: `working_sheets`

The working sheet summarizes operational work and financial components for a driver/duty slip.

Schema fields include:

- Working-sheet number and work date
- Driver and duty-slip reference
- Opening and closing meter
- Total kilometres
- Total hours
- Overtime hours
- Base amount
- Extra-kilometre amount
- Overtime amount
- Allowance amount
- Expense amount
- Other amount
- Total amount
- Remarks and status

**Working-sheet status values:**

- `draft`
- `submitted`
- `approved`
- `rejected`
- `completed`

### Driver Attendance

Database table: `driver_attendances`

Attendance records include driver/date information, attendance status, in/out times, total hours, source, remarks and an optional working-sheet reference.

The schema supports attendance categories such as present, absent, half-day, leave, holiday, weekly-off and on-duty, along with other stored status values. Refer to the enum definition in the SQL dump for the complete list used by this database version.

## Phase 4 — Driver Allowances, Expenses & Advances

### Driver Allowances

Database table: `driver_allowances`

Duty-linked allowance entries include driver and duty-slip references, allowance item, quantity, rate, amount and status.

The allowance master supports fixed, per-day, per-kilometre and per-hour calculation types.

Examples present in the supplied database include overtime, outdoor day/night allowances, Sunday/holiday extra duty, airport-related extra duty, meal-related allowances and location-specific extra duty entries. These are database configuration examples, not universal rules for every duty.

### Driver Expenses

Database table: `driver_expenses`

Driver expense entries support duty-linked expense records with item/expense reference, quantity, rate, amount, receipt/document file and status.

### Driver Advances

Database table: `driver_advances`

Advance records are associated with a driver and may be linked to a duty slip. The schema includes amount, date-related information, remarks and workflow status.

**Advance status values:**

- `pending`
- `approved`
- `rejected`
- `paid`
- `cancelled`

## Phase 5 — Payroll & Salary Slips

### Salary Processing

Database table: `salary_processings`

Salary processing records are organized by driver and salary month/year.

The schema includes fields for:

- Working days
- Present, absent and paid days
- Overtime and duty days
- Total kilometres
- Basic salary
- Allowance totals
- Overtime amount
- Working-sheet base and extra-kilometre amounts
- Reimbursement and other amounts
- Bonus and other earnings
- Gross salary
- Advance, loan, penalty and other deductions
- Total deductions
- Net salary
- Processing, approval and payment-related user/date fields

**Salary processing status values:**

- `draft`
- `processed`
- `approved`
- `paid`
- `cancelled`

### Salary Slip

Database table: `salary_slips`

Salary slips retain a salary-period record linked to salary processing and the driver. The schema stores salary-slip reference, earnings, deductions, net salary and payment/issue-related fields.

The exact salary-slip generation layout and payment-status choices are application-defined.

## Phase 6 — Reports, Logs & Supporting Services

The database includes the following supporting tables:

- `user_histories` — recorded user activity/history.
- `whatsapp_message_logs` — WhatsApp message log records.
- `image_meta` — image metadata.
- `image_optimization_logs` — image optimization log records.
- `jobs`, `job_batches`, `failed_jobs` — Laravel queue/job infrastructure.
- `cache`, `cache_locks` — cache infrastructure.
- `sessions` — session storage.
- `migrations` — migration history.

Reports such as driver, client, vehicle, duty, working-sheet, payroll and expense reports may be provided by application screens/queries. Their exact filters, export formats and access permissions should be verified in the running application.

---

# 👥 User Roles & Responsibility

| Role | Responsibilities |
|---|---|
| Admin | Manage users and access, maintain master data, oversee operational and payroll records, and monitor system activity according to configured permissions |
| Operations | Review travel requests, coordinate duty assignments, allocate drivers/vehicles, monitor duty slips and ensure working-sheet completion |
| Accountant | Review attendance and working sheets, verify allowances/expenses/advances, prepare salary processing, review deductions and maintain payment records |
| Driver | Access driver-side functions made available by the application and interact with assigned duty/driver records |

> Role names are confirmed in the database. The table above is a business-level explanation; the exact allowed actions must be confirmed from routes, middleware, policies and controllers.

---

# 🔄 Detailed End-to-End Process

## Step 1 — Travel Request Creation

1. A client or authorized staff member provides a travel requirement.
2. The request is recorded in `travel_requests`.
3. Trip dates, pickup/drop locations, route details, passenger information and instructions are stored as applicable.
4. The request enters the configured review process.
5. Its status records the current stage.

## Step 2 — Request Review

1. Operations reviews the request information.
2. The request can be approved, rejected or cancelled according to the workflow.
3. An approved/assignable request proceeds to resource allocation.
4. Request status can later reflect assignment and completion.

## Step 3 — Driver & Vehicle Assignment

1. Operations opens the request for assignment.
2. A driver is selected from `drivers`.
3. A vehicle is selected from `vehicle_management`.
4. Reporting time/location and assignment remarks are recorded.
5. The assignment is stored in `duty_assignments`.
6. Assignment status tracks its operational progress.

## Step 4 — Duty Execution

1. A duty slip is created/linked to the assignment.
2. Driver, vehicle, duty date and trip information are associated.
3. Duty status moves through the configured lifecycle.
4. Opening/closing meter readings and time details are captured where applicable.
5. Supporting remarks and images can be stored.
6. Completed duty information becomes an input to working-sheet preparation.

## Step 5 — Working Sheet Preparation

1. A working sheet is created for the relevant duty/driver.
2. Opening and closing meter values are recorded.
3. Total kilometres and hours are determined.
4. Overtime hours and applicable financial components are entered/calculated.
5. Allowances, expenses and other amounts are included as applicable.
6. The working sheet is submitted for review.
7. It can be approved, rejected for correction or completed according to the application workflow.

## Step 6 — Attendance & Supporting Financial Entries

1. Driver attendance is maintained for the relevant dates.
2. Duty-linked allowances are entered where applicable.
3. Driver expenses and receipt details are recorded.
4. Driver advances are recorded and tracked through their statuses.
5. The relevant records are reviewed before payroll processing.

## Step 7 — Monthly Salary Processing

1. Select the driver and payroll month/year.
2. Review working days and attendance totals.
3. Review duty days, kilometres and overtime.
4. Verify basic salary and working-sheet amounts.
5. Verify allowances, reimbursement, bonus and other earnings.
6. Review advances, loans, penalties and other deductions.
7. Calculate/review gross salary, total deductions and net salary.
8. Move the processing record through the configured processing and approval stages.

## Step 8 — Salary Slip & Payment

1. A salary-slip record is linked to the salary processing and driver.
2. Salary period and earning/deduction totals are retained.
3. Payment-related date/status information is maintained.
4. Salary slip is issued/generated through the application.
5. Payment status is updated according to the actual payment process.

---

# 💰 Payroll Calculation Structure

The database stores the following groups of payroll values.

## Working Sheet Components

```text
Working Sheet Components:
    Base Amount
  + Extra KM Amount
  + Overtime Amount
  + Allowance Amount
  + Expense Amount
  + Other Amount
```

## Salary Earnings

```text
Salary Earnings may include:
    Basic Salary
  + Allowances
  + Overtime
  + Working Sheet Amounts
  + Reimbursements
  + Bonus
  + Other Earnings
```

## Salary Deductions

```text
Salary Deductions may include:
    Advance Deduction
  + Loan Deduction
  + Penalty
  + Other Deductions
```

## Net Salary

```text
Net Salary = Gross Salary - Total Deductions
```

> **Important:** These are conceptual groupings of fields present in the database, not a certified reproduction of the application's exact calculation algorithm. The exact inclusion rules, rounding, fixed-duty/general-duty differences and prevention of duplicate counting must be confirmed in the payroll service/controller code before using this section as an accounting specification.

---

# 📑 Core Business Documents

The system's main operational and payroll records include:

1. Travel Request
2. Duty Assignment
3. Duty Slip
4. Working Sheet
5. Driver Attendance Record
6. Driver Allowance Entry
7. Driver Expense Entry
8. Driver Advance Record
9. Monthly Salary Processing
10. Salary Slip
11. Operational and payroll reports (where enabled in the application)

---

# 🧰 Technology Stack

The following table distinguishes the technologies identified in the supplied project description/database from environment versions that need repository/server verification.

| Category | Technology | Purpose |
|---|---|---|
| Backend Framework | Laravel | Application framework, routing, request handling, services and application structure |
| Backend Language | PHP | Server-side business logic |
| Database | MySQL | Persistent storage for transport, driver, duty and payroll records |
| Database Engine | InnoDB | Transactional relational table storage shown in the SQL dump |
| Frontend Templates | Blade (project stack) | Server-rendered application views |
| UI Framework | Bootstrap 5 (project stack) | Responsive layout and interface components |
| JavaScript | jQuery (project stack) | Client-side interactions where used |
| ORM / Data Access | Laravel Eloquent (Laravel capability) | Model-based database access where implemented |
| Database Changes | Laravel Migrations | Versioned database schema management |
| Dependency Management | Composer | PHP package installation and dependency management |
| CLI | Laravel Artisan | Application commands, migrations, cache and maintenance tasks |
| Queue Infrastructure | Laravel queue tables present | Background job infrastructure |
| Cache Infrastructure | Laravel cache tables present | Cache storage infrastructure |
| Session Storage | Database session table present | Persistent session storage when configured |
| Version Control | Git & GitHub | Source-code history and collaboration |
| Web Server | Deployment configuration dependent | HTTP/HTTPS delivery of the live application |

### Version Information

- The supplied SQL dump identifies **MySQL Server 8.4.13** at the time the dump was generated.
- The same dump header identifies **PHP 8.4.28** for the phpMyAdmin export environment; this is not proof of the live application's PHP runtime.
- The developer's recent local environment report identified **Laravel 13.44.1** and **PHP 8.6.0**.
- The original README text mentioned Laravel 11 and PHP 8.3+. That information is outdated relative to the developer's later local environment report.
- The exact production PHP/Laravel versions must be checked on the deployed server before publishing them as production facts.

To verify the repository's actual package constraints and installed versions:

```bash
php -v
composer --version
php artisan about
composer show laravel/framework
```

---

# ✨ Features

## Transport Operations

- Travel request record management.
- Request status tracking.
- Client reference management.
- Driver and vehicle master records.
- Vehicle category and type management.
- Duty assignment records.
- Driver/vehicle allocation.
- Assignment status tracking.
- Duty slip creation and lifecycle tracking.
- Duty date, time and meter information.
- Duty remarks and supporting images.
- Working-sheet preparation and review.

## Driver Management

- Driver profile and employment data.
- Fixed-duty/general-duty classification.
- Licence and document-related fields.
- Driver attendance records.
- Driver duty history through linked records.
- Driver allowances, expenses and advance records.

## Working Sheet & Duty Accounting

- Opening and closing meter values.
- Total kilometres.
- Total duty hours.
- Overtime hours.
- Base amount.
- Extra kilometre amount.
- Overtime amount.
- Allowance amount.
- Expense amount.
- Other amount.
- Total amount.
- Draft, submission and review status tracking.

## Allowance & Expense Management

- Configurable allowance master.
- Fixed allowance.
- Per-day allowance.
- Per-kilometre allowance.
- Per-hour allowance.
- Driver/duty-linked allowance entries.
- Driver/duty-linked expense entries.
- Quantity, rate and amount fields.
- Receipt/document reference for expenses.
- Approval/payment-related status tracking.

## Payroll Management

- Monthly driver salary processing.
- Working-day and attendance totals.
- Present/absent/paid-day fields.
- Duty-day and kilometre totals.
- Overtime values.
- Basic salary and allowance totals.
- Working-sheet amount components.
- Bonus and other earnings.
- Advance, loan, penalty and other deductions.
- Gross salary and net salary fields.
- Processing and approval status.
- Payment-related fields.
- Salary-slip records.

## System & Supporting Features

- User roles recorded in the database.
- Session storage structure.
- Password-reset token storage.
- User activity-history table.
- WhatsApp message log table.
- Image metadata and optimization log tables.
- Laravel queue, cache and failed-job infrastructure tables.

> A database table proves that a storage structure exists; it does not by itself prove that a corresponding screen, automated integration or end-user feature is enabled in production. Feature availability depends on the deployed application code and configuration.

---

# 🔐 Status & Workflow Reference

| Record | Status values found in the supplied SQL schema |
|---|---|
| Travel Request | `pending`, `approved`, `rejected`, `assigned`, `completed`, `cancelled` |
| Duty Assignment | `pending`, `assigned`, `accepted`, `rejected`, `started`, `completed`, `cancelled` |
| Duty Slip | `open`, `started`, `completed`, `cancelled` |
| Working Sheet | `draft`, `submitted`, `approved`, `rejected`, `completed` |
| Driver Advance | `pending`, `approved`, `rejected`, `paid`, `cancelled` |
| Driver Allowance | `pending`, `approved`, `rejected`, `paid`, `cancelled` |
| Driver Expense | `pending`, `approved`, `rejected`, `paid`, `cancelled` |
| Salary Processing | `draft`, `processed`, `approved`, `paid`, `cancelled` |
| Driver | `active`, `on_leave`, `notice_period`, `resigned`, `terminated`, `inactive` |
| Vehicle | `active`, `inactive`, `maintenance`, `sold` |

---

# 🗄️ Database Structure

The supplied SQL dump is named `transportops` and contains **31 tables**.

| Table | Purpose |
|---|---|
| `users` | User accounts and role-related identity |
| `sessions` | Session records |
| `password_reset_tokens` | Password reset token storage |
| `user_histories` | User activity/history |
| `clients` | Client master records |
| `drivers` | Driver master and employment details |
| `vehicle_categories` | Vehicle category master |
| `vehicle_types` | Vehicle type master |
| `vehicle_management` | Vehicle records |
| `vehicle_prices` | Vehicle price records |
| `travel_requests` | Client/trip request records |
| `duty_assignments` | Request-to-driver/vehicle assignment records |
| `duty_slips` | Duty execution records |
| `working_sheets` | Duty work and financial summary |
| `driver_attendances` | Driver attendance records |
| `allowances` | Allowance master |
| `driver_allowances` | Driver/duty allowance entries |
| `expenses` | Expense master |
| `driver_expenses` | Driver/duty expense entries |
| `driver_advances` | Driver advance records |
| `salary_processings` | Monthly payroll processing |
| `salary_slips` | Salary slip records |
| `whatsapp_message_logs` | WhatsApp message logs |
| `image_meta` | Image metadata |
| `image_optimization_logs` | Image optimization logs |
| `jobs` | Queue jobs |
| `job_batches` | Queue batch records |
| `failed_jobs` | Failed queue jobs |
| `cache` | Cache entries |
| `cache_locks` | Cache locks |
| `migrations` | Database migration history |

## Logical Relationship Overview

```text
CLIENTS
   |
   | client reference
   v
TRAVEL_REQUESTS
   |
   | request reference
   v
DUTY_ASSIGNMENTS <--------- DRIVERS
   |                       VEHICLE_MANAGEMENT
   |
   | assignment reference
   v
DUTY_SLIPS
   |
   +----------------------> WORKING_SHEETS
   |
   +----------------------> DRIVER_ALLOWANCES <---- ALLOWANCES
   |
   +----------------------> DRIVER_EXPENSES <------- EXPENSES
   |
   +----------------------> DRIVER_ADVANCES

DRIVERS
   |
   +----------------------> DRIVER_ATTENDANCES
   |
   +----------------------> SALARY_PROCESSINGS
                                  |
                                  v
                              SALARY_SLIPS
```

> This is a logical relationship guide based on the table names and columns in the supplied dump. It is not a replacement for the exact foreign-key diagram. Confirm foreign-key constraints and Eloquent relationships in migrations and models.

---

# 📂 Project Structure

The project structure below reflects the Laravel application organization described for this repository. Actual files and additional folders may vary by repository revision.

```text
transport-operations-driver-payroll/
│
├── app/
│   ├── Console/
│   ├── Enums/
│   ├── Helpers/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   ├── Notifications/
│   ├── Providers/
│   ├── Services/
│   ├── Traits/
│   └── ViewModels/
│
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── composer.lock
└── README.md
```

---

# 🚀 Installation Process

These steps are for setting up a **local development copy**. Do not run installation, migration, seed or reset commands on the live client database without an approved maintenance plan and a verified backup.

## 1. System Requirements

Install and verify:

- Linux, macOS or Windows development environment.
- PHP version compatible with the repository's `composer.json`.
- Required PHP extensions listed by Composer/Laravel.
- Composer.
- MySQL compatible with the database dump.
- Git.
- A web server or PHP development server.

Check installed tools:

```bash
php -v
composer --version
mysql --version
git --version
```

Check the repository's PHP and Laravel constraints before choosing/upgrading PHP:

```bash
grep -n '"php"\|"laravel/framework"' composer.json
```

## 2. Clone the Repository

```bash
git clone https://github.com/govind663/transport-operations-driver-payroll.git

cd transport-operations-driver-payroll
```

If the repository is private, make sure your GitHub account has access.

## 3. Install PHP Dependencies

```bash
composer install
```

If Composer reports missing PHP extensions, install the extensions required by the project's `composer.json` and `composer.lock`. Do not blindly ignore platform requirements on a production server.

## 4. Configure Environment

Create the local environment file:

```bash
cp .env.example .env
```

Open `.env` and configure the local application and database settings.

Example only — replace the values with your own local database details:

```dotenv
APP_NAME="DriveFlow ERP"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=transportops
DB_USERNAME=your_local_db_user
DB_PASSWORD=your_local_db_password
```

Do not copy production passwords, application keys, API tokens or credentials into GitHub.

## 5. Generate Application Key

```bash
php artisan key:generate
```

This generates the local `APP_KEY` in `.env`.

## 6. Create a Local Database

Open MySQL:

```bash
mysql -u root -p
```

Create the database:

```sql
CREATE DATABASE transportops
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Exit MySQL:

```sql
EXIT;
```

Make sure the database name and credentials match your local `.env`.

## 7. Import the Supplied SQL Backup (Existing Data Setup)

If you have the authorized `transportops` SQL backup and need the existing client-like dataset locally, import it into a separate local database.

Example:

```bash
mysql -u your_local_db_user -p transportops < transportops.sql
```

Replace `transportops.sql` with the actual path to your SQL dump.

**Important:**

- Import only into a local/test database.
- Never import a development dump over the live client database.
- The dump may contain personal, employee, financial or operational information. Keep it private and restrict access.
- Do not publish SQL dumps, `.env` files or client records in a public repository.

## 8. Run Migrations — Only for a Fresh Empty Database

If you are creating a fresh database instead of importing an existing SQL backup:

```bash
php artisan migrate
```

Do not automatically run migrations after importing a full SQL dump. First inspect the migration table and compare the imported schema with the repository's migrations to avoid duplicate-table or schema-conflict errors.

## 9. Seed Reference Data — Only When Appropriate

```bash
php artisan db:seed
```

Run seeders only after checking their contents. Some seeders may create default users or duplicate reference data. Do not run them against imported client data unless you understand their effects.

## 10. Storage Link

If the application uses Laravel's public storage disk:

```bash
php artisan storage:link
```

## 11. Clear/Rebuild Local Caches

```bash
php artisan optimize:clear
```

## 12. Run the Application

```bash
php artisan serve
```

Open:

```text
http://127.0.0.1:8000
```

## 13. Verify the Application

```bash
php artisan about
php artisan route:list
php artisan migrate:status
php artisan test
```

Also verify manually:

- Login and role-based navigation.
- Client, driver and vehicle master screens.
- Travel request creation and status changes.
- Duty assignment and duty-slip lifecycle.
- Working-sheet calculations and review.
- Attendance and driver financial entries.
- Monthly salary processing and salary-slip records.
- Upload/download behavior for supporting documents.
- Logs and queue behavior if background jobs are enabled.

---

# 🧪 Testing & Quality Checks

Before deploying any code change:

1. Run the automated test suite.
2. Check application logs for exceptions.
3. Verify migrations against a test database.
4. Test the changed workflow using the appropriate role.
5. Verify totals and payroll calculations against approved sample cases.
6. Check file uploads and permissions if affected.
7. Confirm that existing client data is not modified unexpectedly.

Useful commands:

```bash
php artisan test
php artisan about
php artisan route:list
php artisan migrate:status
```

---

# 🔒 Security, Backup & Maintenance

Because the application contains driver, client, operational and payroll records:

- Keep `.env` outside version control.
- Never commit passwords, API keys, tokens or production credentials.
- Restrict database access to authorized users and hosts.
- Use HTTPS for the live application.
- Use role-based authorization and server-side validation.
- Validate uploaded file type, size and access permissions.
- Back up database and uploaded documents before maintenance.
- Store backups securely with restricted access.
- Test database restoration periodically.
- Review application logs and failed queue jobs.
- Apply framework, PHP and dependency security updates after compatibility testing.
- Do not run `migrate:fresh`, `db:wipe` or destructive seeders against production.
- Preserve payroll history and issued salary-slip records.

---

# 📅 Project Completion Status

DriveFlow ERP has been completed, deployed and is being actively used by the client.

- [x] System foundation and user access structures
- [x] Client master data
- [x] Driver management data
- [x] Vehicle categories, types and vehicle records
- [x] Travel request workflow
- [x] Duty assignment workflow
- [x] Duty-slip lifecycle
- [x] Working-sheet records
- [x] Driver attendance records
- [x] Allowance master and driver allowance records
- [x] Expense master and driver expense records
- [x] Driver advance records
- [x] Monthly salary processing records
- [x] Salary-slip records
- [x] Production deployment
- [x] Active client usage

---

# 📈 Future Enhancements

The following are potential future enhancements and are not represented as completed features unless separately implemented and verified:

- Driver mobile application.
- Client self-service portal.
- GPS and live vehicle tracking.
- Push notifications.
- Expanded SMS/WhatsApp automation.
- Invoice and billing management.
- External API integrations.
- Advanced operational analytics.
- Additional export and reporting capabilities.

---

# 🖥️ Application Screenshots

The following screenshots show the main screens of the live DriveFlow ERP application developed for Mastermind Travels.

> **Screenshot assets:** `public/backend/assets/img/Mastermind Travels Services/`

### Driver Attendance\n\n<p align="center">\n    <img src="public/backend/assets/img/Mastermind%20Travels%20Services/Driver%20Attendance%20Transport%20Operations%20ERP.jpg" alt="Driver Attendance — DriveFlow ERP" width="100%">\n</p>\n\n### Salary Slips\n\n<p align="center">\n    <img src="public/backend/assets/img/Mastermind%20Travels%20Services/Salary%20Slips%20Transport%20Operations%20ERP.jpg" alt="Salary Slips — DriveFlow ERP" width="100%">\n</p>\n\n### Duty Slips\n\n<p align="center">\n    <img src="public/backend/assets/img/Mastermind%20Travels%20Services/Duty%20Slips%20Transport%20Operations%20ERP.jpg" alt="Duty Slips — DriveFlow ERP" width="100%">\n</p>\n\n### Duty Assignments\n\n<p align="center">\n    <img src="public/backend/assets/img/Mastermind%20Travels%20Services/Duty%20Assignments%20Transport%20Operations%20ERP.jpg" alt="Duty Assignments — DriveFlow ERP" width="100%">\n</p>\n\n### Salary Processing\n\n<p align="center">\n    <img src="public/backend/assets/img/Mastermind%20Travels%20Services/Salary%20Processing%20Transport%20Operations%20ERP.jpg" alt="Salary Processing — DriveFlow ERP" width="100%">\n</p>\n\n### Home\n\n<p align="center">\n    <img src="public/backend/assets/img/Mastermind%20Travels%20Services/Home%20Transport%20Operations%20ERP.jpg" alt="Home — DriveFlow ERP" width="100%">\n</p>\n\n### Working Sheets\n\n<p align="center">\n    <img src="public/backend/assets/img/Mastermind%20Travels%20Services/Working%20Sheets%20Transport%20Operations%20ERP.jpg" alt="Working Sheets — DriveFlow ERP" width="100%">\n</p>\n\n### Travel Requests\n\n<p align="center">\n    <img src="public/backend/assets/img/Mastermind%20Travels%20Services/Travel%20Requests%20Transport%20Operations%20ERP.jpg" alt="Travel Requests — DriveFlow ERP" width="100%">\n</p>\n\n### Login\n\n<p align="center">\n    <img src="public/backend/assets/img/Mastermind%20Travels%20Services/Transport%20Operations%20ERP%20Login.jpg" alt="Login — DriveFlow ERP" width="100%">\n</p>\n\n### Driver Management\n\n<p align="center">\n    <img src="public/backend/assets/img/Mastermind%20Travels%20Services/Driver%20Management%20Transport%20Operations%20ERP.jpg" alt="Driver Management — DriveFlow ERP" width="100%">\n</p>\n\n# 👨‍💻 Developer

**Abhishek Jha**

Senior PHP & Laravel Developer

Areas of specialization:

- Enterprise ERP Development
- CRM Development
- HRMS
- Transport Management Systems
- REST API Development
- Business Process Automation
- Database Design
- Performance Optimization

---

# 📞 Contact

- **Email:** codingthunder1997@gmail.com
- **Mobile:** +91 9004763926
- **GitHub:** https://github.com/govind663
- **LinkedIn:** https://www.linkedin.com/in/abhishek-laravel-developer/

---

# 📌 Project Information

```text
Project Name : DriveFlow ERP
Client       : Mastermind Travels
Version      : 1.0.0
Status       : Completed & Live
Usage        : Actively used by the client
Framework    : Laravel (verify exact deployed version)
Language     : PHP (verify exact deployed version)
Database     : MySQL
Architecture : Laravel MVC / Transport CRM / ERP
Live URL     : https://transport.mastermindtravels.net/
```

---

<p align="center">
    <strong>© 2026 Abhishek Jha</strong>
</p>

<p align="center">
    <strong>DriveFlow ERP — Transport Operations & Driver Payroll Management System</strong>
</p>

<p align="center">
    Developed for Mastermind Travels.
</p>
