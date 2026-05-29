# Design Document: EHCA School Management System

## Overview

The EHCA School Management System (EHCA-SMS) is a full-stack, multi-role web application built on **Laravel 12 / PHP 8.2 / MySQL / Blade / Tailwind CSS**. It centralises every academic, administrative, financial, communication, and reporting activity of ECWA Hills Christian Academy — a JSS1–JSS3 Basic School in Maitama, Abuja.

The system supports seven roles (Super_Administrator, Principal, VP_Academics, VP_Administration, Bursar, Teacher, Parent) and covers 22 functional modules: Authentication, Session/Term Management, Class/Arm Management, Subject Management, Admission, Student Profiles, Staff Management, Attendance, Examinations & CA, Grading, Report Cards, Fee Structure, Payments & Billing, Communications & Notifications, Promotions & Graduation, Library, Inventory, Transport, Dashboard, Reports & Analytics, Audit Log, and Security.

### Key Design Decisions

| Decision | Choice | Rationale |
|---|---|---|
| Backend framework | Laravel 12 | Requirement 22.6; mature ecosystem, built-in RBAC primitives |
| PHP version | 8.2 | Requirement 22.6; fibers, readonly properties, enum support |
| Database | MySQL 8.0+ | Requirement 22.6; JSON columns, window functions for ranking |
| Frontend | Blade + Tailwind CSS + Alpine.js + AJAX (Axios/Fetch) | Requirement 22.6; utility-first CSS with minimal JavaScript for interactivity |
| Auth | Laravel Breeze (session-based) | Simpler than Sanctum for a monolithic app; CSRF built-in |
| RBAC | Spatie Laravel-Permission | Battle-tested, policy-compatible, DB-driven |
| PDF generation | DomPDF (barryvdh/laravel-dompdf) | Blade-to-PDF pipeline; no external service |
| Excel export | Maatwebsite/Laravel-Excel | XLSX + CSV; integrates with Eloquent collections |
| Notifications | Laravel Notifications (mail + SMS via Twilio/Africa's Talking) | Pluggable channels; queue-backed for reliability |
| Queue | Laravel Queue (database driver, upgradeable to Redis) | Async notifications; retry logic built-in |
| Property-based testing | Pest PHP + `pestphp/pest-plugin-faker` | Native Laravel test runner; property-style tests via `it()->repeat()` |

---

## Architecture

### High-Level Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                        Browser / Mobile                         │
│         Tailwind CSS + Alpine.js + Blade + AJAX (Axios)         │
└────────────────────────────┬────────────────────────────────────┘
                             │ HTTPS / TLS 1.2+
┌────────────────────────────▼────────────────────────────────────┐
│                     Laravel 12 Application                      │
│  ┌──────────────┐  ┌──────────────┐  ┌────────────────────────┐ │
│  │  HTTP Layer  │  │  Queue Layer │  │   Scheduled Commands   │ │
│  │  (Routes,    │  │  (Notifs,    │  │   (Attendance alerts,  │ │
│  │  Middleware, │  │   Reports)   │  │    Report generation)  │ │
│  │  Controllers)│  └──────────────┘  └────────────────────────┘ │
│  └──────┬───────┘                                               │
│         │                                                       │
│  ┌──────▼───────────────────────────────────────────────────┐   │
│  │                    Service Layer                         │   │
│  │  AdmissionService  │  AttendanceService  │  GradeService │   │
│  │  FeeService        │  ReportService      │  AuditService │   │
│  │  NotificationService│ PromotionService   │  AuthService  │   │
│  └──────┬───────────────────────────────────────────────────┘   │
│         │                                                       │
│  ┌──────▼───────────────────────────────────────────────────┐   │
│  │              Eloquent ORM / Query Builder                │   │
│  └──────┬───────────────────────────────────────────────────┘   │
└─────────┼───────────────────────────────────────────────────────┘
          │
┌─────────▼──────────┐    ┌──────────────────┐
│   MySQL 8.0+       │    │  File Storage    │
│   (Primary DB)     │    │  (Photos, PDFs,  │
│                    │    │   Backups)       │
└────────────────────┘    └──────────────────┘
```

### Directory Structure

```
app/
├── Console/Commands/          # Artisan commands (backup, attendance-alert)
├── Exceptions/                # Custom exception handlers
├── Http/
│   ├── Controllers/
│   │   ├── Auth/              # Login, logout, password reset
│   │   ├── Admin/             # Super_Administrator controllers
│   │   ├── Academic/          # VP_Academics controllers
│   │   ├── Finance/           # Bursar controllers
│   │   ├── Teacher/           # Teacher controllers
│   │   ├── Parent/            # Parent portal controllers
│   │   └── Api/               # AJAX JSON endpoints
│   ├── Middleware/
│   │   ├── RoleMiddleware.php
│   │   ├── AccountActiveMiddleware.php
│   │   └── AuditMiddleware.php
│   └── Requests/              # Form Request validation classes
├── Models/                    # Eloquent models
├── Policies/                  # Authorization policies
├── Services/                  # Business logic services
├── Notifications/             # Laravel notification classes
├── Jobs/                      # Queued jobs
├── Exports/                   # Laravel Excel export classes
└── View/Components/           # Blade components

database/
├── migrations/
├── seeders/
└── factories/

resources/
├── views/
│   ├── layouts/
│   │   ├── app.blade.php      # Authenticated shell
│   │   ├── auth.blade.php     # Login/register shell
│   │   └── print.blade.php    # Report card / receipt print shell
│   ├── components/            # Reusable Blade components
│   ├── dashboard/
│   ├── admin/
│   ├── academic/
│   ├── finance/
│   ├── teacher/
│   ├── parent/
│   └── reports/
└── js/
    └── app.js                 # Tailwind CSS + Alpine.js + Axios bootstrap

routes/
├── web.php                    # All web routes (grouped by role)
└── api.php                    # AJAX/JSON endpoints
```

### Middleware Stack

| Middleware | Purpose |
|---|---|
| `auth` | Redirect unauthenticated users to login |
| `verified` | Email verification (optional) |
| `role:Super_Administrator` | Spatie role gate |
| `account.active` | Block deactivated staff accounts |
| `audit` | Auto-log route access for sensitive areas |
| Laravel's built-in `csrf`, `xss` sanitization | Security (Req 22.8) |

---

## Components and Interfaces

### Role-Based Access Control (RBAC)

Implemented via **Spatie Laravel-Permission**. Roles are seeded; permissions are assigned per role.

```
Roles:
  Super_Administrator  → all permissions (wildcard)
  Principal            → academic oversight, announcements, promotions, report card approval
  VP_Academics         → subject assignment, exam approval, academic reports
  VP_Administration    → discipline records, administrative reports
  Bursar               → fee structure, payments, financial reports
  Teacher              → attendance, score entry, remarks
  Parent               → view child profile, download report card/invoice/receipt
```

### Service Layer Interfaces

Each service is a plain PHP class injected via Laravel's service container.

```php
// AdmissionService
interface AdmissionServiceInterface {
    public function approve(AdmissionApplication $app, array $classData): Student;
    public function generateAdmissionNumber(): string;
    public function generateStudentId(): string;
}

// AttendanceService
interface AttendanceServiceInterface {
    public function record(ClassArm $classArm, array $records, Carbon $date): void;
    public function calculatePercentage(Student $student, Term $term): float;
    public function notifyAbsentParents(array $absentStudents): void;
}

// GradeService
interface GradeServiceInterface {
    public function calculateGrade(float $totalScore): GradeBand;
    public function calculatePosition(Student $student, Subject $subject, ClassArm $arm, Term $term): int;
    public function recalculateTermGrades(Term $term): void;
}

// FeeService
interface FeeServiceInterface {
    public function generateInvoices(FeeStructure $structure): Collection;
    public function recordPayment(Invoice $invoice, array $paymentData): Receipt;
    public function reversePayment(Payment $payment, string $reason): void;
}

// ReportService
interface ReportServiceInterface {
    public function generateReportCard(Student $student, Term $term): ReportCard;
    public function exportPdf(string $view, array $data): string; // returns file path
    public function exportExcel(string $exportClass, array $filters): string;
}

// AuditService
interface AuditServiceInterface {
    public function log(string $action, Model $record, array $before, array $after): void;
}

// PromotionService
interface PromotionServiceInterface {
    public function recommend(Student $student, Session $session): PromotionOutcome;
    public function approve(Student $student, PromotionOutcome $outcome, ?string $overrideReason): void;
}

// NotificationService
interface NotificationServiceInterface {
    public function sendAbsenceAlert(Student $student, Carbon $date): void;
    public function sendFeeReminder(Student $student, Invoice $invoice): void;
    public function sendReportCardReady(Student $student, Term $term): void;
    public function sendAnnouncement(Announcement $announcement): void;
}
```

### AJAX / API Endpoints

All AJAX endpoints are under `/api/v1/` and return JSON. They require session authentication (same cookie as web).

| Method | Endpoint | Purpose | Roles |
|---|---|---|---|
| GET | `/api/v1/dashboard/metrics` | Live dashboard counters | Admin, Principal |
| GET | `/api/v1/classes/{classArm}/students` | Student list for attendance | Teacher |
| POST | `/api/v1/attendance` | Submit attendance batch | Teacher |
| GET | `/api/v1/students/{id}/scores` | Score sheet for a student | Teacher, VP_Academics |
| POST | `/api/v1/scores` | Submit/update scores | Teacher |
| GET | `/api/v1/invoices/{studentId}` | Student invoice list | Bursar, Parent |
| POST | `/api/v1/payments` | Record payment | Bursar |
| GET | `/api/v1/grading-system` | Current grade bands | All auth |
| GET | `/api/v1/sessions/active` | Active session + term | All auth |
| GET | `/api/v1/students/search` | Typeahead student search | Admin, Bursar |
| GET | `/api/v1/library/overdue` | Overdue books list | Library staff |
| POST | `/api/v1/notifications/test` | Test notification config | Super_Admin |

---

## Data Models

### Entity Relationship Overview

```
sessions ──< terms
classes ──< class_arms ──< student_class_arm_assignments
students ──< student_class_arm_assignments
students ──< admissions
students ──< attendance_records
students ──< student_scores
students ──< invoices ──< payments
students ──< library_cards ──< book_borrowings
students ──< transport_allocations
students ──< discipline_records
students ──< promotion_records
subjects ──< class_arm_subjects
class_arms ──< class_arm_subjects ──< student_scores
users ──< staff_profiles
users ──< parent_profiles
fee_structures ──< fee_structure_items
grade_bands (grading system)
audit_logs
announcements
inventory_items
transport_routes ──< transport_allocations
library_books ──< book_borrowings
```

### Database Migrations

#### `users` table
```sql
id, name, email (unique), password, role (enum), is_active (bool, default true),
last_login_at, failed_login_count (tinyint, default 0), locked_at (nullable),
remember_token, created_at, updated_at
```

#### `sessions_academic` table (avoids collision with Laravel's `sessions` table)
```sql
id, label (varchar 20, unique, e.g. "2025/2026"), is_active (bool, default false),
created_by (FK users), created_at, updated_at
```

#### `terms` table
```sql
id, session_id (FK), name (enum: First Term|Second Term|Third Term),
opening_date (date), closing_date (date), is_active (bool, default false),
created_at, updated_at
-- INDEX: (session_id, name) UNIQUE
-- CHECK: closing_date >= opening_date
```

#### `classes` table
```sql
id, name (enum: JSS1|JSS2|JSS3), created_at, updated_at
```

#### `arms` table
```sql
id, name (enum: A|B|C), created_at, updated_at
```

#### `class_arms` table
```sql
id, class_id (FK), arm_id (FK), created_at, updated_at
-- UNIQUE(class_id, arm_id)
```

#### `class_arm_teachers` table (class teacher assignment)
```sql
id, class_arm_id (FK), teacher_user_id (FK users), session_id (FK), term_id (FK),
created_at, updated_at
-- UNIQUE(class_arm_id, session_id, term_id)
```

#### `subjects` table
```sql
id, name (varchar 100, unique), code (varchar 10, unique), is_active (bool, default true),
created_at, updated_at
```

#### `class_arm_subjects` table
```sql
id, class_arm_id (FK), subject_id (FK), session_id (FK), term_id (FK),
teacher_user_id (FK users, nullable),
created_at, updated_at
-- UNIQUE(class_arm_id, subject_id, session_id, term_id)
```

#### `students` table
```sql
id, admission_number (varchar 20, unique), student_id (varchar 20, unique),
full_name, gender (enum: Male|Female), date_of_birth (date),
nationality, state_of_origin, lga, religion,
home_address, passport_photo (varchar, path),
blood_group, genotype, allergies (text, nullable), medical_conditions (text, nullable),
previous_school (nullable), last_class_completed (nullable), transfer_certificate (varchar, nullable),
status (enum: Active|Graduated|Transferred|Withdrawn, default Active),
created_at, updated_at
-- INDEX: admission_number, student_id, full_name
```

#### `student_guardians` table
```sql
id, student_id (FK), father_name, father_occupation (nullable),
mother_name, mother_occupation (nullable),
guardian_name (nullable), guardian_phone (nullable),
parent_phone, parent_email,
created_at, updated_at
```

#### `student_class_assignments` table
```sql
id, student_id (FK), class_arm_id (FK), session_id (FK), term_id (FK),
is_current (bool, default true),
created_at, updated_at
-- INDEX: (student_id, session_id, term_id)
```

#### `parent_accounts` table
```sql
id, user_id (FK users), student_id (FK), is_primary (bool, default true),
created_at, updated_at
```

#### `staff_profiles` table
```sql
id, user_id (FK users, unique), staff_id (varchar 20, unique),
qualification, employment_date (date), department,
phone_number, salary_info (encrypted text, nullable),
created_at, updated_at
```

#### `attendance_records` table
```sql
id, student_id (FK), class_arm_id (FK), session_id (FK), term_id (FK),
date (date), status (enum: Present|Absent|Late|Excused),
recorded_by (FK users), created_at, updated_at
-- UNIQUE(student_id, date)
-- INDEX: (class_arm_id, date), (student_id, term_id)
```

#### `student_scores` table
```sql
id, student_id (FK), class_arm_subject_id (FK class_arm_subjects),
session_id (FK), term_id (FK),
assignment (tinyint, 0-10), class_test (tinyint, 0-10),
project (tinyint, 0-10), mid_term_test (tinyint, 0-10),
examination (tinyint, 0-60),
total_score (tinyint generated as assignment+class_test+project+mid_term_test+examination STORED),
grade (varchar 2, nullable), position (tinyint, nullable),
teacher_remarks (text, nullable),
submitted_by (FK users), submitted_at (timestamp),
is_approved (bool, default false), approved_by (FK users, nullable), approved_at (nullable),
created_at, updated_at
-- UNIQUE(student_id, class_arm_subject_id, term_id)
```

#### `grade_bands` table
```sql
id, min_score (tinyint), max_score (tinyint), grade (varchar 2),
label (varchar 30), remark (varchar 50),
is_active (bool, default true),
created_at, updated_at
-- CHECK: min_score <= max_score
-- CHECK: min_score >= 0 AND max_score <= 100
```

#### `report_cards` table
```sql
id, student_id (FK), session_id (FK), term_id (FK),
class_teacher_comment (text, nullable), principal_comment (text, nullable),
promotion_status (enum: Promoted|Repeated|Graduated, nullable),
is_approved (bool, default false), approved_by (FK users, nullable), approved_at (nullable),
pdf_path (varchar, nullable),
created_at, updated_at
-- UNIQUE(student_id, term_id)
```

#### `fee_structures` table
```sql
id, class_id (FK), session_id (FK), term_id (FK),
created_by (FK users), created_at, updated_at
-- UNIQUE(class_id, session_id, term_id)
```

#### `fee_structure_items` table
```sql
id, fee_structure_id (FK), fee_type (varchar 50), amount (decimal 10,2),
created_at, updated_at
```

#### `invoices` table
```sql
id, invoice_number (varchar 20, unique), student_id (FK),
fee_structure_id (FK), session_id (FK), term_id (FK),
total_amount (decimal 10,2), amount_paid (decimal 10,2, default 0),
outstanding_balance (decimal 10,2 generated as total_amount - amount_paid STORED),
status (enum: Unpaid|Partial|Paid, default Unpaid),
created_at, updated_at
-- INDEX: (student_id, term_id)
```

#### `payments` table
```sql
id, invoice_id (FK), student_id (FK),
amount (decimal 10,2), payment_date (date),
payment_method (enum: Cash|Bank Transfer|POS|Online),
reference_number (varchar 50), receipt_number (varchar 20, unique),
recorded_by (FK users), is_reversed (bool, default false),
reversal_reason (text, nullable), reversed_by (FK users, nullable), reversed_at (nullable),
created_at, updated_at
```

#### `announcements` table
```sql
id, title (varchar 200), body (text), author_id (FK users),
target_audience (enum: All|Staff|Parents|Students),
published_at (timestamp, nullable), created_at, updated_at
```

#### `notification_logs` table
```sql
id, recipient_user_id (FK users, nullable), recipient_contact (varchar 100),
notification_type (varchar 50), channel (enum: SMS|Email),
status (enum: Pending|Sent|Failed), error_details (text, nullable),
retry_count (tinyint, default 0), sent_at (nullable),
created_at, updated_at
```

#### `promotion_records` table
```sql
id, student_id (FK), session_id (FK),
from_class_arm_id (FK class_arms), to_class_arm_id (FK class_arms, nullable),
outcome (enum: Promoted|Repeated|Graduated),
recommended_outcome (enum: Promoted|Repeated|Graduated),
override_reason (text, nullable), approved_by (FK users),
fee_balance_acknowledged (bool, default false),
created_at, updated_at
```

#### `discipline_records` table
```sql
id, student_id (FK), type (enum: Warning|Suspension|Commendation),
description (text), incident_date (date),
recorded_by (FK users), created_at, updated_at
```

#### `library_books` table
```sql
id, title (varchar 200), author (varchar 100), isbn (varchar 20, unique, nullable),
category (varchar 50), total_quantity (tinyint), available_quantity (tinyint),
created_at, updated_at
-- CHECK: available_quantity >= 0 AND available_quantity <= total_quantity
```

#### `library_cards` table
```sql
id, student_id (FK, unique), card_number (varchar 20, unique),
is_active (bool, default true), created_at, updated_at
```

#### `book_borrowings` table
```sql
id, library_card_id (FK), book_id (FK library_books),
borrow_date (date), expected_return_date (date),
actual_return_date (date, nullable), is_returned (bool, default false),
fine_amount (decimal 8,2, default 0), recorded_by (FK users),
created_at, updated_at
-- INDEX: (is_returned, expected_return_date) for overdue queries
```

#### `inventory_items` table
```sql
id, name (varchar 100), category (enum: ICT Equipment|Furniture|School Assets|Sports Equipment),
quantity (int), condition (enum: Good|Fair|Poor|Decommissioned),
acquisition_date (date, nullable), location (varchar 100, nullable),
decommissioned_at (date, nullable), created_at, updated_at
```

#### `transport_routes` table
```sql
id, route_name (varchar 100), description (text, nullable),
vehicle_registration (varchar 20), vehicle_type (varchar 50),
driver_name (varchar 100), driver_phone (varchar 20),
created_at, updated_at
```

#### `transport_allocations` table
```sql
id, student_id (FK), transport_route_id (FK), session_id (FK),
allocated_by (FK users), created_at, updated_at
-- UNIQUE(student_id, session_id)
```

#### `audit_logs` table
```sql
id, user_id (FK users, nullable), action_type (varchar 100),
model_type (varchar 100, nullable), model_id (bigint, nullable),
before_values (json, nullable), after_values (json, nullable),
ip_address (varchar 45), user_agent (varchar 255, nullable),
created_at
-- INDEX: (user_id, created_at), (model_type, model_id), (action_type)
```

#### `system_settings` table
```sql
id, key (varchar 100, unique), value (text), created_at, updated_at
```

---

## Error Handling

### Validation Layer (Form Requests)

Every write operation uses a dedicated `FormRequest` class. Validation rules enforce:
- Required fields, max lengths, enum values
- Score range checks (0–10 for CA components, 0–60 for exam)
- Date ordering (term closing ≥ opening)
- Non-negative fee amounts
- Password complexity (regex)
- Unique constraints (email, admission number, etc.)

Validation failures return HTTP 422 with a JSON errors object for AJAX requests, or redirect back with `$errors` for Blade forms.

### Service Layer Exceptions

Custom exception hierarchy:

```
EhcaException (base)
├── AdmissionRollbackException   — wraps failed admission approval steps
├── DuplicateAssignmentException — subject/class-arm duplicate
├── GradingConflictException     — overlapping grade bands
├── InsufficientStockException   — library book unavailable
├── InvalidPaymentException      — zero/negative payment
└── NotificationDeliveryException — queued, retried automatically
```

All exceptions are caught in `app/Exceptions/Handler.php`. User-facing messages are friendly; technical details go to the Laravel log.

### Database Transactions

All multi-step operations (admission approval, payment recording, promotion) are wrapped in `DB::transaction()`. On failure, the transaction rolls back and the appropriate exception is thrown.

### HTTP Error Pages

Custom Blade views for 401, 403, 404, 419 (CSRF), 422, 429 (rate limit), 500.

---

## Blade View Structure and Layout Hierarchy

```
layouts/
  app.blade.php          ← authenticated shell (navbar, sidebar, footer)
    @yield('content')
  auth.blade.php         ← login/register shell (centered card)
  print.blade.php        ← minimal shell for PDF/print views

components/
  alert.blade.php        ← success/error/warning flash messages
  breadcrumb.blade.php
  data-table.blade.php   ← reusable table with pagination
  stat-card.blade.php    ← dashboard metric card
  modal.blade.php        ← Tailwind CSS + Alpine.js modal wrapper
  pagination.blade.php

dashboard/
  admin.blade.php        ← Super_Administrator / Principal dashboard
  teacher.blade.php
  parent.blade.php

admin/
  sessions/index, create, edit
  terms/index, create, edit
  classes/index, create
  subjects/index, create, edit
  staff/index, create, edit, show
  students/index, create (admission), edit, show
  grading/index, edit
  settings/index
  audit-log/index

academic/
  subjects/assign (class-arm subject assignment)
  scores/index, entry (score sheet per class-arm)
  report-cards/index, review, approve

finance/
  fee-structures/index, create, edit
  invoices/index, show
  payments/create, index
  reports/collection, debtors

teacher/
  attendance/index, record
  scores/entry
  remarks/index

parent/
  dashboard
  report-cards/show, download
  invoices/index, show, download
  announcements/index

reports/
  academic/class-performance, subject-performance, student-progress
  financial/revenue, debtors, payment-analysis
  administrative/attendance, enrollment, promotion, graduation

library/
  books/index, create, edit
  borrowings/index, create, return
  overdue/index

inventory/
  items/index, create, edit

transport/
  routes/index, create, edit
  allocations/index, create
```

---

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system — essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*


### Property 1: RBAC Enforcement

*For any* authenticated user and any system feature, the user's access to that feature must be granted if and only if their assigned role has the corresponding permission — and must be denied for all other roles.

**Validates: Requirements 1.1, 1.4**

---

### Property 2: Single Active Session and Term Invariant

*For any* sequence of session or term activation operations, after each operation completes, the count of active sessions must be exactly 1 (or 0 if none has ever been activated), and the count of active terms within the active session must be at most 1.

**Validates: Requirements 2.3, 2.4**

---

### Property 3: Term Date Ordering Rejection

*For any* (opening_date, closing_date) pair where closing_date is strictly earlier than opening_date, the validator must reject the input and return a descriptive error — and must accept the input when closing_date ≥ opening_date.

**Validates: Requirements 2.7**

---

### Property 4: Duplicate Class-Arm Rejection

*For any* class-arm combination that already exists in the system, a second attempt to create the same combination must be rejected with a descriptive error, leaving the original record unchanged.

**Validates: Requirements 3.5**

---

### Property 5: Admission Required Field Validation

*For any* admission form submission where one or more required fields are null or empty, the validator must reject the submission and identify the missing field(s) — and must accept the submission when all required fields are present and valid.

**Validates: Requirements 5.9**

---

### Property 6: Admission Approval Transactional Atomicity

*For any* admission approval where any automated step (Admission_Number generation, Student_ID generation, Parent Portal Account creation, or class assignment) fails, the system must roll back all changes such that no partial student record, parent account, or class assignment exists after the failure.

**Validates: Requirements 5.10**

---

### Property 7: Attendance Percentage Calculation

*For any* student with `present_days` days present out of `total_days` total school days (where 0 ≤ present_days ≤ total_days and total_days > 0), the calculated attendance percentage must equal `round(present_days / total_days * 100, 2)`.

**Validates: Requirements 6.3**

---

### Property 8: Attendance Submission Idempotence

*For any* (class_arm, date) pair, submitting attendance records twice must result in exactly one attendance record per student for that date — the second submission updates the existing record rather than creating a duplicate.

**Validates: Requirements 8.3**

---

### Property 9: Score Total Calculation

*For any* valid score tuple (assignment ∈ [0,10], class_test ∈ [0,10], project ∈ [0,10], mid_term_test ∈ [0,10], examination ∈ [0,60]), the system-calculated total_score must equal assignment + class_test + project + mid_term_test + examination.

**Validates: Requirements 9.2**

---

### Property 10: Student Position Ranking Invariant

*For any* set of students with scores in a subject within a class-arm for a term, the assigned positions must form a valid ranking: all positions are in the range [1, N] where N is the number of students, positions are assigned in descending order of total_score, and students with equal scores receive the same position.

**Validates: Requirements 9.4**

---

### Property 11: Score Component Range Validation

*For any* score value that exceeds the maximum for its component (assignment > 10, class_test > 10, project > 10, mid_term_test > 10, examination > 60), the validator must reject the input and return a descriptive error identifying the component and its maximum — and must accept values within the valid range.

**Validates: Requirements 9.6**

---

### Property 12: Grade Band Coverage and Non-Overlap Invariant

*For any* valid grading system configuration, the union of all grade band ranges must exactly cover the integer interval [0, 100] with no gaps and no overlaps — and any configuration that violates this must be rejected by the validator.

**Validates: Requirements 10.4, 10.5**

---

### Property 13: Non-Positive Amount Rejection

*For any* fee structure item amount ≤ 0 or payment amount ≤ 0, the validator must reject the input and return a descriptive error — and must accept amounts > 0.

**Validates: Requirements 12.5, 13.7**

---

### Property 14: Payment Balance Update Correctness

*For any* invoice with outstanding_balance B and a valid payment of amount P (where 0 < P ≤ B), after recording the payment: the invoice's outstanding_balance must equal B − P, a receipt must exist for the payment, and the invoice status must reflect the new balance (Paid if B − P = 0, Partial otherwise).

**Validates: Requirements 13.2**

---

### Property 15: Library Book Availability Enforcement

*For any* book with available_quantity = 0, any borrow transaction attempt must be rejected with a descriptive error, and the book's available_quantity must remain 0 after the rejected attempt.

**Validates: Requirements 16.7**

---

### Property 16: Password Complexity Validation

*For any* password string, the validator must accept it if and only if it satisfies all of: length ≥ 8, contains at least one uppercase letter, at least one lowercase letter, at least one digit, and at least one special character — rejecting any string that fails any single rule.

**Validates: Requirements 22.2**

---

### Property 17: Account Lockout State Machine

*For any* user account, after exactly 5 consecutive failed authentication attempts, the account must be locked (locked_at is set, further login attempts are rejected) — and the account must remain unlocked after fewer than 5 consecutive failures.

**Validates: Requirements 22.3**

---

## Testing Strategy

### Dual Testing Approach

The system uses both **unit/example-based tests** and **property-based tests** for comprehensive coverage.

**Unit tests** (Pest PHP) cover:
- Specific examples demonstrating correct behavior (e.g., a known score tuple produces the expected total)
- Integration points between services (e.g., admission approval triggers library card creation)
- Edge cases and error conditions (e.g., empty admission form, zero payment)
- Controller responses (HTTP status codes, redirect targets, JSON shapes)

**Property-based tests** (Pest PHP with Faker-driven generators) cover:
- All 17 correctness properties defined above
- Each property test runs a minimum of **100 iterations** with randomized inputs
- Each test is tagged with a comment: `// Feature: ehca-school-management-system, Property N: <property_text>`

### Property-Based Testing Library

**Pest PHP** (`pestphp/pest`) with **Faker** (`fakerphp/faker`) for data generation. Property-style tests use `it()->repeat(100, fn() => ...)` or a custom `forAll()` helper that generates N random inputs and asserts the property for each.

Example structure:
```php
it('calculates attendance percentage correctly', function () {
    $faker = Faker\Factory::create();
    repeat(100, function () use ($faker) {
        $total = $faker->numberBetween(1, 200);
        $present = $faker->numberBetween(0, $total);
        $result = AttendanceService::calculatePercentage($present, $total);
        expect($result)->toBe(round($present / $total * 100, 2));
    });
})->repeat(1);
// Feature: ehca-school-management-system, Property 7: Attendance Percentage Calculation
```

### Unit Testing Balance

Unit tests focus on:
- Authentication flows (login, lockout, session expiry)
- Role permission matrix (each role × each permission)
- Report card PDF generation (structure, required fields)
- Invoice generation from fee structure
- Promotion recommendation algorithm

Property tests handle:
- All numeric calculations (scores, percentages, balances)
- All validation rules (ranges, required fields, date ordering)
- All uniqueness/idempotence invariants
- All state machine transitions (lockout, session activation)

### Test Organization

```
tests/
├── Unit/
│   ├── Services/
│   │   ├── AdmissionServiceTest.php
│   │   ├── AttendanceServiceTest.php
│   │   ├── GradeServiceTest.php
│   │   ├── FeeServiceTest.php
│   │   └── PromotionServiceTest.php
│   └── Models/
│       └── InvoiceTest.php
├── Feature/
│   ├── Auth/
│   │   ├── LoginTest.php
│   │   └── AccountLockoutTest.php
│   ├── Admin/
│   │   ├── SessionManagementTest.php
│   │   └── AdmissionTest.php
│   ├── Academic/
│   │   ├── ScoreEntryTest.php
│   │   └── GradingSystemTest.php
│   └── Finance/
│       └── PaymentTest.php
└── Property/
    ├── RbacPropertyTest.php           # Property 1
    ├── SessionInvariantTest.php       # Property 2
    ├── DateValidationTest.php         # Property 3
    ├── DuplicateRejectionTest.php     # Property 4
    ├── AdmissionValidationTest.php    # Properties 5, 6
    ├── AttendancePropertyTest.php     # Properties 7, 8
    ├── ScorePropertyTest.php          # Properties 9, 10, 11
    ├── GradingPropertyTest.php        # Property 12
    ├── AmountValidationTest.php       # Property 13
    ├── PaymentPropertyTest.php        # Property 14
    ├── LibraryPropertyTest.php        # Property 15
    └── SecurityPropertyTest.php      # Properties 16, 17
```

### Integration Tests

For features involving external services (SMS, email, PDF generation):
- Use Laravel's `Notification::fake()` and `Mail::fake()` to assert notifications are dispatched
- Use `Storage::fake()` for PDF file generation
- Run 1–3 representative examples per integration point

### Smoke Tests

Single-execution checks for:
- All 9 class-arm combinations exist after seeding
- Default grade bands cover [0, 100]
- Super_Administrator role has all permissions
- HTTPS redirect is active (checked via HTTP response header)
