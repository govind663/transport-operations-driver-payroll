<div align="center">
  <img src="https://mastermindtravels.net/wp-content/uploads/2025/07/logo-300x88.png" alt="Mastermind Travels Logo" width="300" />
  <h1>DriveFlow ERP</h1>
  <h3>Transport Operations & Driver Payroll Management System</h3>
  <p><strong>Live CRM:</strong> <a href="https://transport.mastermindtravels.net/">https://transport.mastermindtravels.net/</a></p>
  <p><strong>Completed · Deployed · In Active Client Use</strong></p>
</div>

---

# PART 1 — ABOUT THE COMPANY, CLIENT & PRODUCT

## About Mastermind Travels

DriveFlow ERP is deployed for Mastermind Travels, a transport and travel-services business. This README identifies the client by the logo and live CRM URL provided by the project owner; it does not make additional claims about the company’s service portfolio.

## About DriveFlow ERP

DriveFlow ERP is a web-based Transport Operations and Driver Payroll Management CRM built to manage transport requests, fleet and driver allocation, duty execution, operational calculations, driver attendance and payroll records within a centralized application. It supports traceable operational records from request intake through payroll processing and salary-slip/payment tracking.

### Business goals

- Centralize travel requests and operational coordination.
- Track assignment of drivers and vehicles.
- Maintain duty execution records and meter/time details.
- Consolidate working sheets and duty-related financial entries.
- Maintain driver attendance, allowances, expenses and advances.
- Support monthly salary calculation, approval and salary-slip records.
- Provide role-oriented access and recorded activity data.

### Client & deployment

- Client: Mastermind Travels
- Live application: https://transport.mastermindtravels.net/
- Status: Completed, deployed and actively used by client
- Client logo: shown at the top of this README



## 1.1 What the system does

The application centralizes the transport company's operational and payroll records:

- Travel request intake and tracking.
- Client, vehicle, driver and vehicle-type master data.
- Driver/vehicle assignment to requests.
- Duty-slip lifecycle tracking and meter readings.
- Working sheets: kilometres, hours, overtime and calculated amounts.
- Driver attendance.
- Allowances and expense reimbursement.
- Driver advance records.
- Monthly salary processing and salary slips.
- User access by role and activity history.
- WhatsApp message delivery logging and image metadata/optimization logs (tables present in the database).

## 1.2 Who uses it

| Role | Main responsibility |
|---|---|
| Admin | System administration, user/access oversight and master/operational control as permitted by the application |
| Operations | Request coordination, assignment, fleet/duty operations and operational records |
| Accountant | Working-sheet/payroll financial review, salary processing, deductions, payment records and reports as permitted |
| Driver | Driver-side duty/records interaction as permitted by the application |

The SQL dump confirms the user roles `admin`, `operations`, `accountant`, and `driver`. Exact route-level permissions are application-defined and should be checked in the code.

## 1.3 Business entities at a glance

- **Travel Request:** customer/employee trip requirements, travel dates, pickup/drop/release locations, passenger and trip instructions.
- **Duty Assignment:** operational allocation of a request to a driver and vehicle.
- **Duty Slip:** execution record of the assigned duty, including dates, time, meter readings and attachments.
- **Working Sheet:** operational and financial summary for a duty slip.
- **Driver:** driver profile, employment details, driver type, licence and document data, bank/nominee information.
- **Vehicle:** fleet identity, category, type, capacity and status.
- **Attendance:** date-based driver attendance and time information.
- **Allowance/Expense:** extra earnings or reimbursable items linked to a driver and duty.
- **Salary Processing:** monthly payroll calculation and processing status.
- **Salary Slip:** issued payroll snapshot/document record.

## 1.4 Live application

- **Production URL:** https://transport.mastermindtravels.net/
- **Client:** Mastermind Travels
- **Deployment state:** Live production
- **Project state:** Completed and in active client use

---

# PART 2 — END-TO-END BUSINESS WORKFLOW

## 2.1 Lifecycle overview

```mermaid
flowchart TD
 A[Travel requirement received] --> B[Create Travel Request]
 B --> C{Request decision}
 C -->|Approved / ready| D[Plan Duty Assignment]
 C -->|Rejected / cancelled| X[Close request]
 D --> E[Select Driver and Vehicle]
 E --> F[Create / track Duty Slip]
 F --> G[Duty starts]
 G --> H[Record execution and meter readings]
 H --> I[Duty completion]
 I --> J[Prepare Working Sheet]
 J --> K[Review / approve Working Sheet]
 K --> L[Attendance, allowances, expenses and advances consolidated]
 L --> M[Monthly Salary Processing]
 M --> N[Review / approve payroll]
 N --> O[Generate Salary Slip]
 O --> P[Payment / mark paid]
```

<small>Workflow interpretation is based on the tables, columns and status values in the supplied SQL dump. The actual UI may impose additional rules or transitions.</small>

## 2.2 Step 1 — Travel request intake

A travel request is recorded with available trip details, such as:

- Request reference (`request_no`).
- Company, requester and employee/contact details.
- Travel date range, pickup time and locations.
- From/to city, pickup, drop and release details.
- Passenger count, purpose and instructions.
- Vehicle type or hire requirements.
- Cost centre and trip identifiers where applicable.

**Request status values in the database:** `pending`, `approved`, `rejected`, `assigned`, `completed`, `cancelled`.

```mermaid
flowchart LR
 A[Request submitted] --> B[pending]
 B --> C{Decision}
 C -->|Approve| D[approved]
 C -->|Reject| E[rejected]
 D --> F[assignment process]
 F --> G[assigned]
 G --> H[completed]
 B --> I[cancelled]
 D --> I
```

## 2.3 Step 2 — Assignment planning

Operations creates an assignment against a travel request and identifies the resources:

- Assignment number (`assignment_no`).
- Linked travel request.
- Driver.
- Vehicle.
- Assignment date/time.
- Reporting time and location.
- Remarks and assignment owner.

**Assignment statuses:** `pending`, `assigned`, `accepted`, `rejected`, `started`, `completed`, `cancelled`.

```mermaid
flowchart TD
 A[Approved / assignable request] --> B[Create duty assignment]
 B --> C[Choose driver]
 C --> D[Choose vehicle]
 D --> E[Set reporting details]
 E --> F[Assignment issued]
 F --> G{Assignment status}
 G -->|accepted| H[Proceed to duty]
 G -->|rejected| I[Reassign / resolve]
 G -->|started| J[Duty in progress]
 J --> K[completed]
```

## 2.4 Step 3 — Duty slip and trip execution

The duty slip is the execution record linked to the duty assignment. It may contain:

- Slip number.
- Assignment, driver, vehicle and vehicle type references.
- Pickup/drop locations and duty date.
- Start/end timestamps.
- Opening/closing meter readings and total kilometres.
- Remarks, route text and uploaded slip images.

**Duty-slip statuses:** `open`, `started`, `completed`, `cancelled`.

Operational sequence:

1. Duty slip is created for an assignment.
2. Duty begins and is tracked as started.
3. Start-time and opening-meter information are captured where used.
4. End-time and closing-meter information are recorded.
5. Distance is recorded/calculated.
6. Duty is completed and supporting slip images/remarks may be attached.

## 2.5 Step 4 — Working sheet

A working sheet consolidates duty execution and its financial components, linked to a duty slip and driver. Database fields include:

- Work date and sheet number.
- Opening and closing meter.
- Total kilometres.
- Total hours and overtime hours.
- Base amount.
- Extra-kilometre amount.
- Overtime amount.
- Allowance amount.
- Expense amount.
- Other amount and total amount.
- Remarks and workflow status.

**Working-sheet statuses:** `draft`, `submitted`, `approved`, `rejected`, `completed`.

```mermaid
flowchart LR
 A[Duty completed] --> B[Create Working Sheet]
 B --> C[draft]
 C --> D[submit]
 D --> E{Review}
 E -->|Approve| F[approved]
 E -->|Reject| G[rejected / corrections]
 F --> H[completed / payroll source]
```

## 2.6 Step 5 — Attendance and financial inputs

Payroll-related records may be consolidated from the monthly records and linked operational items.

### Attendance
`driver_attendances` stores driver/date, status, in/out times, total hours, source, remarks and optional working-sheet link. The database supports a broad set of attendance statuses (including present, absent, half-day, leave, holiday, weekly-off, on-duty and others).

### Allowances
`allowances` defines allowance codes, names, rates, calculation types and active status. Calculation types in the dump are:

- `fixed`
- `per_day`
- `per_km`
- `per_hour`

`driver_allowances` records allowance items against a driver and duty slip, including quantity, rate, amount and item status.

### Expenses
`expenses` stores expense definitions. `driver_expenses` records items against driver and duty slip, including quantity, rate, amount, receipt/document file and status.

### Advances
`driver_advances` records driver advances tied to duty slips, amounts, date range, remarks and approval/payment-related status.

## 2.7 Step 6 — Monthly salary processing

`salary_processings` stores payroll for a driver, month and year. Fields indicate payroll inputs and calculated totals, including:

- Working days, present/absent/paid days.
- Overtime and duty days.
- Total kilometres.
- Basic salary.
- Allowances and overtime.
- Working-sheet base, extra KM, reimbursement, other and total.
- Bonus and other earnings.
- Gross salary.
- Advance, loan, penalty and other deductions.
- Total deductions and net salary.
- Processing, approval and payment actors/date.

**Salary processing statuses:** `draft`, `processed`, `approved`, `paid`, `cancelled`.

```mermaid
flowchart TD
 A[Select driver and salary month] --> B[Collect attendance and duty totals]
 B --> C[Collect working sheet totals]
 C --> D[Collect allowance and expense amounts]
 D --> E[Add earnings and deductions]
 E --> F[Calculate gross and net]
 F --> G[draft]
 G --> H[processed]
 H --> I{Approval}
 I -->|Approved| J[approved]
 I -->|Needs correction| G
 J --> K[Payment]
 K --> L[paid]
```

## 2.8 Step 7 — Salary slip and payment record

`salary_slips` stores the salary slip snapshot linked to salary processing and driver. It repeats the monthly totals and includes:

- Slip number and salary period.
- Earnings/deductions and net salary.
- Payment date and payment status.
- Generated/issued metadata.

Payment status is stored as text (`payment_status`) and the slip status is also stored as text (`status`); their precise allowed values are application-defined in this dump.

---

# PART 3 — MODULES, DATABASE AND BUSINESS RULES

## 3.1 Core modules

| Module | Primary database table(s) | Purpose |
|---|---|---|
| User & access | `users`, `sessions`, `user_histories` | Users, roles, sessions and recorded user activity |
| Client management | `clients` | Client/contact, company, tax and billing details |
| Driver management | `drivers` | Driver profile, employment, type, licence and documents |
| Vehicle categories | `vehicle_categories` | Fleet classification |
| Vehicle types | `vehicle_types` | Vehicle type master |
| Vehicle management | `vehicle_management`, `vehicle_prices` | Vehicle records and dated price records |
| Travel requests | `travel_requests` | Trip/request information and request status |
| Duty assignments | `duty_assignments` | Driver and vehicle assignment |
| Duty slips | `duty_slips` | Duty execution, meter data and attachments |
| Working sheets | `working_sheets` | Duty calculations and review status |
| Attendance | `driver_attendances` | Daily attendance/time records |
| Allowance master | `allowances` | Allowance definitions and calculation basis |
| Driver allowances | `driver_allowances` | Duty-linked allowance entries |
| Expense master | `expenses` | Expense definitions |
| Driver expenses | `driver_expenses` | Duty-linked expense items/receipts |
| Driver advances | `driver_advances` | Driver advance records |
| Payroll | `salary_processings` | Monthly salary calculations and processing status |
| Salary slips | `salary_slips` | Salary slip snapshot, issue and payment fields |
| WhatsApp log | `whatsapp_message_logs` | Message tracking/log data |
| Image handling | `image_meta`, `image_optimization_logs` | Image metadata and optimization request logs |

## 3.2 Technology Stack

The project is a Laravel-based web application. Technology details below reflect the project context and available database/development information; confirm deployed versions from the live server or project manifests before treating version numbers as production facts.

| Layer | Technology | Role in the application |
|---|---|---|
| Backend framework | Laravel 13 (reported in local development) | Routing, application structure, validation, middleware, services, database access and business logic |
| Language/runtime | PHP 8.6 (reported locally) | Server-side application runtime |
| Database | MySQL | Persistent business records and operational/payroll data |
| UI | Blade templates | Server-rendered application views (project context) |
| UI styling | Bootstrap | Responsive layout and interface components (project context) |
| Frontend scripting | jQuery / JavaScript | Interactive page behavior (project context) |
| Dependency management | Composer | PHP package installation and dependency resolution |
| Database tooling | phpMyAdmin / MySQL tools | Database inspection/export/import |

### Why this stack

- Laravel provides a structured framework for routes, middleware, validation, models, services and maintainable backend code.
- PHP executes server-side application logic.
- MySQL persists operational records, payroll data, reference masters and workflow states.
- Blade supports server-side view rendering.
- Bootstrap provides responsive layout patterns; JavaScript/jQuery supports interactive behavior where implemented.
- Composer manages PHP packages and dependency versions.

### Feature inventory

- Role-oriented user accounts for Admin, Operations, Accountant and Driver (roles are present in the database; exact access rules are defined in application code).
- Client, driver and fleet master management.
- Travel request tracking with request-status lifecycle.
- Driver/vehicle assignment records.
- Duty-slip lifecycle, time/meter information and image attachment metadata.
- Working-sheet records for kilometres, hours, overtime and amount components.
- Driver attendance records and attendance statuses.
- Allowance definitions and duty-linked allowance entries, with fixed/per-day/per-km/per-hour calculation types.
- Expense definitions and driver expense/receipt records.
- Driver advance records and statuses.
- Monthly salary processing, earnings/deductions/net totals and processing status.
- Salary-slip snapshots and payment-status records.
- Activity-history, WhatsApp message logging and image optimization/metadata logging tables.

## 3.3 Driver types

The `drivers.driver_type` column has these values:

- **Fixed duty (`fixed_duty`):** driver record includes a monthly gross salary field. The dump does not establish all calculation rules for this category.
- **General duty (`general_duty`):** driver category is stored; the detailed pay rules must be confirmed from application code.

## 3.4 Financial calculation overview

The schema supports a payroll model composed of fixed/basic salary and/or working-sheet-based operational amounts, allowances, overtime, reimbursements, additional earnings and deductions.

A high-level representation of the stored fields is:

```text
Working Sheet Total
  = Base Amount
  + Extra KM Amount
  + Overtime Amount
  + Allowance Amount
  + Expense Amount
  + Other Amount

Gross Salary
  = Basic Salary
  + Allowance Amount
  + Overtime Amount
  + Working-Sheet Components
  + Bonus
  + Other Earnings

Net Salary
  = Gross Salary
  - Advance Deduction
  - Loan Deduction
  - Penalty Deduction
  - Other Deductions
```

This is a conceptual grouping of database fields, not a verified exact arithmetic formula from source code. The application may avoid double-counting or use category-specific rules.

## 3.5 Relationship map

```mermaid
erDiagram
 TRAVEL_REQUESTS ||--o{ DUTY_ASSIGNMENTS : "request may be assigned"
 DRIVERS ||--o{ DUTY_ASSIGNMENTS : "assigned driver"
 VEHICLE_MANAGEMENT ||--o{ DUTY_ASSIGNMENTS : "assigned vehicle"
 DUTY_ASSIGNMENTS ||--o{ DUTY_SLIPS : "execution record"
 DRIVERS ||--o{ DUTY_SLIPS : "driver"
 VEHICLE_MANAGEMENT ||--o{ DUTY_SLIPS : "vehicle"
 DUTY_SLIPS ||--o{ WORKING_SHEETS : "work calculation"
 DRIVERS ||--o{ WORKING_SHEETS : "driver"
 DUTY_SLIPS ||--o{ DRIVER_ALLOWANCES : "allowance items"
 ALLOWANCES ||--o{ DRIVER_ALLOWANCES : "allowance definition"
 DUTY_SLIPS ||--o{ DRIVER_EXPENSES : "expense items"
 EXPENSES ||--o{ DRIVER_EXPENSES : "expense definition"
 DUTY_SLIPS ||--o{ DRIVER_ADVANCES : "advance records"
 DRIVERS ||--o{ DRIVER_ATTENDANCES : "attendance"
 DRIVERS ||--o{ SALARY_PROCESSINGS : "monthly processing"
 SALARY_PROCESSINGS ||--o{ SALARY_SLIPS : "salary slip record"
 DRIVERS ||--o{ SALARY_SLIPS : "slip recipient"
```

<small>This relationship diagram represents logical links suggested by the table columns. Actual FK constraints, cardinality and application behavior should be confirmed against migrations/models.</small>

## 3.6 Status reference

| Entity | Status values recorded in the SQL schema |
|---|---|
| Travel Request | pending, approved, rejected, assigned, completed, cancelled |
| Duty Assignment | pending, assigned, accepted, rejected, started, completed, cancelled |
| Duty Slip | open, started, completed, cancelled |
| Working Sheet | draft, submitted, approved, rejected, completed |
| Driver Advance | pending, approved, rejected, paid, cancelled |
| Driver Allowance | pending, approved, rejected, paid, cancelled |
| Driver Expense | pending, approved, rejected, paid, cancelled |
| Salary Processing | draft, processed, approved, paid, cancelled |
| Driver | active, on_leave, notice_period, resigned, terminated, inactive |
| Vehicle | active, inactive, maintenance, sold |

---

# PART 4 — OPERATING, DEVELOPMENT AND MAINTENANCE GUIDE

## 4.1 Live system access

- **Production CRM:** https://transport.mastermindtravels.net/
- Use credentials provided by the system/client administrator.
- Access and actions depend on the role and configured permissions.

## 4.2 Suggested day-to-day operating sequence

### Operations team
1. Review incoming travel requests.
2. Confirm request details and status.
3. Arrange driver and vehicle assignment.
4. Monitor assignment and duty-slip progress.
5. Follow up on completed duties.
6. Ensure working sheets and supporting details are submitted for review.

### Accounts/payroll team
1. Review attendance for the pay period.
2. Verify working sheets and kilometre/hour totals.
3. Review allowances, expense claims and advance records.
4. Prepare salary processing for the selected month.
5. Review earning and deduction totals.
6. Complete approval/payment workflow as enabled.
7. Generate/issue salary slips and update payment records.

### Admin
1. Maintain user accounts and role access.
2. Keep client, vehicle, vehicle-type, driver, expense and allowance masters updated.
3. Monitor operational records and data quality.
4. Review audit/activity information where available.
5. Coordinate backups and maintenance with the technical administrator.

## 4.3 Technology and project details

The application is a Laravel-based web ERP. Project-specific dependency and runtime versions should be read from `composer.json`, `composer.lock`, deployment configuration and `php artisan about` rather than inferred from this SQL dump.

The recent local development environment reported Laravel 13.44.1 and PHP 8.6.0. These versions should only be advertised as production versions if the deployed server is verified to use them.

## 4.4 Installation prerequisites

Prepare a compatible PHP runtime and extensions, Composer, MySQL, Git and a web server before installing. Use the project's `composer.json` and deployment documentation as the authoritative compatibility checklist.

Typical prerequisites:

- PHP version compatible with the project manifest.
- Required PHP extensions listed by Composer (verify using `composer check-platform-reqs`).
- Composer 2.x.
- MySQL database/server and a database account.
- Git.
- Web server configured to serve Laravel's `public/` directory.
- HTTPS/TLS configuration for production.

## 4.5 Local development setup (generic Laravel procedure)

> Confirm project-specific commands and environment values against the repository before executing on a live server.

1. Clone the repository and enter the project directory.
2. Install PHP dependencies using Composer.
3. Copy `.env.example` to `.env` and configure the database and other environment values.
4. Generate the Laravel application key if required for a new environment.
5. Create the database and configure database credentials.
6. Run migrations only against the intended environment.
7. Create/seed required users and reference data as documented by the project.
8. Link storage if the application uses public uploads.
9. Run tests.
10. Start a local development server and verify the workflow.

Example command sequence for a fresh local environment:

```bash
git clone https://github.com/govind663/transport-operations-driver-payroll.git
cd transport-operations-driver-payroll

composer install
cp .env.example .env
php artisan key:generate

# Verify runtime and dependency compatibility
composer check-platform-reqs
php -v
composer --version

# Configure DB_* values in .env before running:
php artisan migrate

# Alternatively, restore a supplied SQL backup into the configured database
# only if you are setting up from an existing database export.
# Do not run both migration and dump-import blindly; choose the correct setup path.

# If project uses public file storage:
php artisan storage:link

php artisan test
php artisan about
php artisan route:list
```

## 4.6 Maintenance and data protection

- Back up database and uploaded documents before maintenance.
- Keep production `.env` and credentials out of Git.
- Do not run destructive migrations, database resets or seeders against production without backup and approval.
- Validate driver, vehicle, request, assignment, duty-slip and working-sheet links before payroll.
- Preserve payroll history and issued salary-slip records.
- Monitor queued jobs, failed jobs, logs and message delivery where those features are used.
- Apply security updates and review access permissions periodically.

## 4.7 Database inventory

The supplied SQL dump (`transportops`) contains the following 31 tables:

`allowances`, `cache`, `cache_locks`, `clients`, `drivers`, `driver_advances`, `driver_allowances`, `driver_attendances`, `driver_expenses`, `duty_assignments`, `duty_slips`, `expenses`, `failed_jobs`, `image_meta`, `image_optimization_logs`, `jobs`, `job_batches`, `migrations`, `password_reset_tokens`, `salary_processings`, `salary_slips`, `sessions`, `travel_requests`, `users`, `user_histories`, `vehicle_categories`, `vehicle_management`, `vehicle_prices`, `vehicle_types`, `whatsapp_message_logs`, `working_sheets`.

## 4.8 Project completion

- [x] Core transport workflow
- [x] Driver and vehicle management
- [x] Travel request and duty assignment
- [x] Duty-slip tracking
- [x] Working-sheet records
- [x] Attendance and payroll data structure
- [x] Allowances, expenses and advances
- [x] Salary processing and salary slips
- [x] Live deployment
- [x] Client active usage

### Deployment checklist

1. Configure environment values securely.
2. Ensure the web server document root points to `public/`.
3. Configure HTTPS.
4. Install dependencies using the intended lockfile.
5. Set correct file ownership/permissions for writable Laravel directories.
6. Run the selected migration/restore strategy after backup and review.
7. Confirm queue, scheduler and mail/message integrations if configured.
8. Test authentication, permissions, request-to-duty flow, working sheets and payroll with safe test data.
9. Check logs and failed jobs.
10. Never expose `.env`, SQL dumps or uploaded sensitive documents publicly.

## 4.9 Developer

**Abhishek Jha**  
Laravel Developer

- GitHub: https://github.com/govind663
- LinkedIn: https://www.linkedin.com/in/abhishek-laravel-developer/
- Email: codingthunder1997@gmail.com

---

**DriveFlow ERP — Transport Operations & Driver Payroll Management System**  
A completed, live CRM used by Mastermind Travels.
