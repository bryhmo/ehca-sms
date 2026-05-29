# Implementation Plan: EHCA School Management System

## Overview

Full-stack Laravel 12 / PHP 8.2 / MySQL 8.0+ / Blade / Tailwind CSS / Alpine.js application for ECWA Hills Christian Academy. The implementation follows a phased approach: project scaffolding → authentication & RBAC → academic core → student/staff management → operational modules → financial modules → communication → reporting → security hardening → property-based tests.

**Tech Stack:** Laravel 12, PHP 8.2, MySQL 8.0+, Blade, Tailwind CSS, Alpine.js, Axios, Spatie Laravel-Permission, DomPDF, Maatwebsite/Laravel-Excel, Pest PHP.

---

## Tasks

- [x] 1. Phase 1 — Project Setup & Database Design
  - [x] 1.1 Scaffold Laravel 12 project and install all dependencies
    - Run `composer create-project laravel/laravel ehca-sms` targeting PHP 8.2
    - Install packages: `spatie/laravel-permission`, `barryvdh/laravel-dompdf`, `maatwebsite/excel`, `laravel/breeze`, `pestphp/pest`, `pestphp/pest-plugin-laravel`, `fakerphp/faker`
    - Install Node packages: `tailwindcss`, `@tailwindcss/forms`, `alpinejs`, `axios`
    - Configure `tailwind.config.js` with content paths for all Blade views
    - Configure `vite.config.js` to compile Tailwind CSS and Alpine.js
    - Set `.env` for MySQL 8.0+ connection, queue driver (`database`), mail, and storage
    - Publish Spatie Permission config and DomPDF config
    - _Requirements: 22.6_

  - [x] 1.2 Create all database migrations in dependency order
    - Migration 01: `users` — id, name, email (unique), password, is_active (bool default true), last_login_at, failed_login_count (tinyint default 0), locked_at (nullable), remember_token, timestamps
    - Migration 02: `sessions_academic` — id, label (varchar 20 unique), is_active (bool default false), created_by (FK users), timestamps
    - Migration 03: `terms` — id, session_id (FK), name (enum: First Term|Second Term|Third Term), opening_date, closing_date, is_active (bool default false), timestamps; UNIQUE(session_id, name); CHECK closing_date >= opening_date
    - Migration 04: `classes` — id, name (enum: JSS1|JSS2|JSS3), timestamps
    - Migration 05: `arms` — id, name (enum: A|B|C), timestamps
    - Migration 06: `class_arms` — id, class_id (FK), arm_id (FK), timestamps; UNIQUE(class_id, arm_id)
    - Migration 07: `class_arm_teachers` — id, class_arm_id (FK), teacher_user_id (FK users), session_id (FK), term_id (FK), timestamps; UNIQUE(class_arm_id, session_id, term_id)
    - Migration 08: `subjects` — id, name (varchar 100 unique), code (varchar 10 unique), is_active (bool default true), timestamps
    - Migration 09: `class_arm_subjects` — id, class_arm_id (FK), subject_id (FK), session_id (FK), term_id (FK), teacher_user_id (FK users nullable), timestamps; UNIQUE(class_arm_id, subject_id, session_id, term_id)
    - _Requirements: 2.1, 3.1, 3.2, 4.1_

  - [x] 1.3 Create student, guardian, and assignment migrations
    - Migration 10: `students` — id, admission_number (varchar 20 unique), student_id (varchar 20 unique), full_name, gender (enum), date_of_birth, nationality, state_of_origin, lga, religion, home_address, passport_photo, blood_group, genotype, allergies (text nullable), medical_conditions (text nullable), previous_school (nullable), last_class_completed (nullable), transfer_certificate (nullable), status (enum: Active|Graduated|Transferred|Withdrawn default Active), timestamps; INDEX on admission_number, student_id, full_name
    - Migration 11: `student_guardians` — id, student_id (FK), father_name, father_occupation (nullable), mother_name, mother_occupation (nullable), guardian_name (nullable), guardian_phone (nullable), parent_phone, parent_email, timestamps
    - Migration 12: `student_class_assignments` — id, student_id (FK), class_arm_id (FK), session_id (FK), term_id (FK), is_current (bool default true), timestamps; INDEX(student_id, session_id, term_id)
    - Migration 13: `parent_accounts` — id, user_id (FK users), student_id (FK), is_primary (bool default true), timestamps
    - Migration 14: `staff_profiles` — id, user_id (FK users unique), staff_id (varchar 20 unique), qualification, employment_date (date), department, phone_number, salary_info (encrypted text nullable), timestamps
    - _Requirements: 5.1–5.5, 6.1, 7.1_

  - [x] 1.4 Create academic, financial, and operational migrations
    - Migration 15: `attendance_records` — id, student_id (FK), class_arm_id (FK), session_id (FK), term_id (FK), date (date), status (enum: Present|Absent|Late|Excused), recorded_by (FK users), timestamps; UNIQUE(student_id, date); INDEX(class_arm_id, date), INDEX(student_id, term_id)
    - Migration 16: `student_scores` — id, student_id (FK), class_arm_subject_id (FK), session_id (FK), term_id (FK), assignment (tinyint 0-10), class_test (tinyint 0-10), project (tinyint 0-10), mid_term_test (tinyint 0-10), examination (tinyint 0-60), total_score (tinyint GENERATED STORED), grade (varchar 2 nullable), position (tinyint nullable), teacher_remarks (text nullable), submitted_by (FK users), submitted_at (timestamp), is_approved (bool default false), approved_by (FK users nullable), approved_at (nullable), timestamps; UNIQUE(student_id, class_arm_subject_id, term_id)
    - Migration 17: `grade_bands` — id, min_score (tinyint), max_score (tinyint), grade (varchar 2), label (varchar 30), remark (varchar 50), is_active (bool default true), timestamps; CHECK min_score <= max_score; CHECK min_score >= 0 AND max_score <= 100
    - Migration 18: `report_cards` — id, student_id (FK), session_id (FK), term_id (FK), class_teacher_comment (text nullable), principal_comment (text nullable), promotion_status (enum nullable), is_approved (bool default false), approved_by (FK users nullable), approved_at (nullable), pdf_path (varchar nullable), timestamps; UNIQUE(student_id, term_id)
    - Migration 19: `fee_structures` — id, class_id (FK), session_id (FK), term_id (FK), created_by (FK users), timestamps; UNIQUE(class_id, session_id, term_id)
    - Migration 20: `fee_structure_items` — id, fee_structure_id (FK), fee_type (varchar 50), amount (decimal 10,2), timestamps
    - Migration 21: `invoices` — id, invoice_number (varchar 20 unique), student_id (FK), fee_structure_id (FK), session_id (FK), term_id (FK), total_amount (decimal 10,2), amount_paid (decimal 10,2 default 0), outstanding_balance (decimal 10,2 GENERATED STORED), status (enum: Unpaid|Partial|Paid default Unpaid), timestamps; INDEX(student_id, term_id)
    - Migration 22: `payments` — id, invoice_id (FK), student_id (FK), amount (decimal 10,2), payment_date (date), payment_method (enum: Cash|Bank Transfer|POS|Online), reference_number (varchar 50), receipt_number (varchar 20 unique), recorded_by (FK users), is_reversed (bool default false), reversal_reason (text nullable), reversed_by (FK users nullable), reversed_at (nullable), timestamps
    - _Requirements: 8.1, 9.1, 10.1, 11.1, 12.1, 13.1_

  - [x] 1.5 Create communication, promotion, and support module migrations
    - Migration 23: `announcements` — id, title (varchar 200), body (text), author_id (FK users), target_audience (enum: All|Staff|Parents|Students), published_at (timestamp nullable), timestamps
    - Migration 24: `notification_logs` — id, recipient_user_id (FK users nullable), recipient_contact (varchar 100), notification_type (varchar 50), channel (enum: SMS|Email), status (enum: Pending|Sent|Failed), error_details (text nullable), retry_count (tinyint default 0), sent_at (nullable), timestamps
    - Migration 25: `promotion_records` — id, student_id (FK), session_id (FK), from_class_arm_id (FK class_arms), to_class_arm_id (FK class_arms nullable), outcome (enum: Promoted|Repeated|Graduated), recommended_outcome (enum), override_reason (text nullable), approved_by (FK users), fee_balance_acknowledged (bool default false), timestamps
    - Migration 26: `discipline_records` — id, student_id (FK), type (enum: Warning|Suspension|Commendation), description (text), incident_date (date), recorded_by (FK users), timestamps
    - Migration 27: `library_books` — id, title (varchar 200), author (varchar 100), isbn (varchar 20 unique nullable), category (varchar 50), total_quantity (tinyint), available_quantity (tinyint), timestamps; CHECK available_quantity >= 0 AND available_quantity <= total_quantity
    - Migration 28: `library_cards` — id, student_id (FK unique), card_number (varchar 20 unique), is_active (bool default true), timestamps
    - Migration 29: `book_borrowings` — id, library_card_id (FK), book_id (FK library_books), borrow_date (date), expected_return_date (date), actual_return_date (date nullable), is_returned (bool default false), fine_amount (decimal 8,2 default 0), recorded_by (FK users), timestamps; INDEX(is_returned, expected_return_date)
    - Migration 30: `inventory_items` — id, name (varchar 100), category (enum: ICT Equipment|Furniture|School Assets|Sports Equipment), quantity (int), condition (enum: Good|Fair|Poor|Decommissioned), acquisition_date (date nullable), location (varchar 100 nullable), decommissioned_at (date nullable), timestamps
    - Migration 31: `transport_routes` — id, route_name (varchar 100), description (text nullable), vehicle_registration (varchar 20), vehicle_type (varchar 50), driver_name (varchar 100), driver_phone (varchar 20), timestamps
    - Migration 32: `transport_allocations` — id, student_id (FK), transport_route_id (FK), session_id (FK), allocated_by (FK users), timestamps; UNIQUE(student_id, session_id)
    - Migration 33: `audit_logs` — id, user_id (FK users nullable), action_type (varchar 100), model_type (varchar 100 nullable), model_id (bigint nullable), before_values (json nullable), after_values (json nullable), ip_address (varchar 45), user_agent (varchar 255 nullable), created_at; INDEX(user_id, created_at), INDEX(model_type, model_id), INDEX(action_type)
    - Migration 34: `system_settings` — id, key (varchar 100 unique), value (text), timestamps
    - _Requirements: 14.1, 15.1, 16.1, 17.1, 18.1, 21.1_

  - [x] 1.6 Create all Eloquent models with relationships, casts, and fillable arrays
    - Create `User`, `AcademicSession`, `Term`, `SchoolClass`, `Arm`, `ClassArm`, `ClassArmTeacher`, `Subject`, `ClassArmSubject` models
    - Create `Student`, `StudentGuardian`, `StudentClassAssignment`, `ParentAccount`, `StaffProfile` models
    - Create `AttendanceRecord`, `StudentScore`, `GradeBand`, `ReportCard` models
    - Create `FeeStructure`, `FeeStructureItem`, `Invoice`, `Payment` models
    - Create `Announcement`, `NotificationLog`, `PromotionRecord`, `DisciplineRecord` models
    - Create `LibraryBook`, `LibraryCard`, `BookBorrowing` models
    - Create `InventoryItem`, `TransportRoute`, `TransportAllocation` models
    - Create `AuditLog`, `SystemSetting` models
    - Define all `belongsTo`, `hasMany`, `hasOne`, `belongsToMany` relationships on each model
    - Add `$casts` for enums, booleans, dates, and JSON columns; add `$fillable` arrays
    - _Requirements: 1.1–22.8 (all modules)_

  - [x] 1.7 Create database seeders and factories
    - `RolesAndPermissionsSeeder`: seed 7 roles (Super_Administrator, Principal, VP_Academics, VP_Administration, Bursar, Teacher, Parent) with full permission matrix using Spatie
    - `SuperAdminSeeder`: seed one Super_Administrator user account
    - `ClassArmSeeder`: seed all 9 class-arm combinations (JSS1A–JSS3C)
    - `SubjectSeeder`: seed the 14 default subjects from Requirement 4.1
    - `GradeBandSeeder`: seed default grade bands A(70-100), B(60-69), C(50-59), D(45-49), E(40-44), F(0-39)
    - `SystemSettingsSeeder`: seed school name, logo path, address, phone numbers, motto
    - Create Eloquent factories for `User`, `Student`, `StudentScore`, `Invoice`, `Payment`, `AttendanceRecord` for use in tests
    - _Requirements: 1.2, 4.1, 10.1, 21.6_

- [ ] 2. Phase 2 — Authentication & RBAC
  - [~] 2.1 Implement Laravel Breeze authentication with custom user fields
    - Install and scaffold Laravel Breeze (Blade stack)
    - Customize login view to use Tailwind CSS (remove any Bootstrap references)
    - Add `is_active`, `failed_login_count`, `locked_at`, `last_login_at` fields to auth logic
    - Create `auth.blade.php` layout (centered card, school logo, Tailwind CSS)
    - Create `LoginController` override: check `is_active`, increment `failed_login_count`, lock after 5 failures, update `last_login_at` on success
    - Create `AccountActiveMiddleware`: reject login for deactivated accounts with friendly error
    - Register middleware in `bootstrap/app.php`
    - _Requirements: 22.1, 22.3, 22.4, 7.4_

  - [ ]* 2.2 Write unit tests for authentication flows
    - Test successful login sets `last_login_at` and resets `failed_login_count`
    - Test deactivated account is blocked with correct error message
    - Test session expiry redirects to login with expiry message
    - _Requirements: 22.1, 22.3, 7.4_

  - [~] 2.3 Implement RBAC with Spatie Laravel-Permission
    - Create `RoleMiddleware` wrapping Spatie's `role` middleware for clean route grouping
    - Create `AuditMiddleware`: log route access for sensitive areas to `audit_logs`
    - Define permission constants in `app/Enums/Permission.php`
    - Assign permissions to roles in `RolesAndPermissionsSeeder` (wildcard for Super_Administrator)
    - Create policies: `StudentPolicy`, `StaffPolicy`, `ScorePolicy`, `InvoicePolicy`, `PaymentPolicy`, `ReportCardPolicy`, `AnnouncementPolicy`, `PromotionPolicy`
    - Register all policies in `AuthServiceProvider`
    - _Requirements: 1.1, 1.2, 1.3, 1.4, 1.5, 1.6, 1.7_

  - [ ]* 2.4 Write unit tests for RBAC permission matrix
    - Test each role can access only its permitted routes (sample 3 routes per role)
    - Test Super_Administrator can access all routes
    - Test unauthorized access returns 403 with error message
    - _Requirements: 1.1, 1.4, 1.5_

  - [~] 2.5 Build password reset and change password flows
    - Customize Breeze password reset views with Tailwind CSS
    - Add password complexity validation (min 8, uppercase, lowercase, digit, special char) in `ChangePasswordRequest` and `ResetPasswordRequest`
    - Create `PasswordController` with `change` and `update` methods
    - Add route `POST /password/change` under `auth` middleware
    - _Requirements: 22.2_

  - [~] 2.6 Create main authenticated layout and navigation
    - Create `layouts/app.blade.php`: sidebar navigation, top navbar, footer, `@yield('content')`, Alpine.js mobile menu toggle
    - Create `layouts/print.blade.php`: minimal shell for PDF/print views
    - Create Blade components: `components/alert.blade.php`, `components/breadcrumb.blade.php`, `components/data-table.blade.php`, `components/stat-card.blade.php`, `components/modal.blade.php`, `components/pagination.blade.php`
    - Sidebar links are role-aware (use `@can` / `@role` directives)
    - Display active session and term in navbar (Requirement 2.8, 19.4)
    - _Requirements: 19.1, 22.5_

- [~] 3. Checkpoint — Phase 1 & 2 complete
  - Run `php artisan migrate:fresh --seed` and verify all tables exist with correct structure
  - Run `php artisan test` to confirm auth tests pass
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 4. Phase 3 — Core Academic Setup (Sessions, Terms, Classes, Arms, Subjects)
  - [~] 4.1 Implement Academic Session management
    - Create `AcademicSessionController` (index, create, store, edit, update, activate)
    - Create `StoreSessionRequest` and `UpdateSessionRequest` with validation (unique label, required fields)
    - Create `SessionService` with `activate(AcademicSession $session)` method: deactivate previous session, activate new one in a DB transaction
    - Create Blade views: `admin/sessions/index.blade.php`, `admin/sessions/create.blade.php`, `admin/sessions/edit.blade.php`
    - Add routes under `role:Super_Administrator` middleware group
    - Log session activation to `audit_logs` via `AuditService`
    - _Requirements: 2.1, 2.3, 2.5, 2.8_

  - [~] 4.2 Implement Term management
    - Create `TermController` (index, create, store, edit, update, activate)
    - Create `StoreTermRequest`: validate opening_date <= closing_date, unique (session_id, name), required fields
    - Create `TermService` with `activate(Term $term)` method: deactivate previous active term in session
    - Create Blade views: `admin/terms/index.blade.php`, `admin/terms/create.blade.php`, `admin/terms/edit.blade.php`
    - Add routes under `role:Super_Administrator` middleware group
    - _Requirements: 2.2, 2.4, 2.6, 2.7, 2.8_

  - [ ]* 4.3 Write property test for Single Active Session/Term Invariant (Property 2)
    - **Property 2: Single Active Session and Term Invariant**
    - Generate random sequences of activate operations; after each, assert exactly 1 active session and ≤ 1 active term
    - **Validates: Requirements 2.3, 2.4**

  - [ ]* 4.4 Write property test for Term Date Ordering Rejection (Property 3)
    - **Property 3: Term Date Ordering Rejection**
    - Generate random (opening_date, closing_date) pairs; assert validator rejects when closing < opening, accepts when closing >= opening
    - **Validates: Requirements 2.7**

  - [~] 4.5 Implement Class, Arm, and Class-Arm management
    - Create `ClassArmController` (index, store, destroy) — classes and arms are fixed enums, only class-arm combinations are managed
    - Create `StoreClassArmRequest`: validate unique (class_id, arm_id)
    - Create `ClassArmTeacherController` (store, update): assign class teacher to class-arm per session/term
    - Create Blade views: `admin/classes/index.blade.php`, `admin/classes/create.blade.php`
    - Add routes under `role:Super_Administrator` middleware group
    - _Requirements: 3.1, 3.2, 3.3, 3.4, 3.5_

  - [ ]* 4.6 Write property test for Duplicate Class-Arm Rejection (Property 4)
    - **Property 4: Duplicate Class-Arm Rejection**
    - Attempt to create the same class-arm combination twice; assert second attempt is rejected and original record is unchanged
    - **Validates: Requirements 3.5**

  - [~] 4.7 Implement Subject management
    - Create `SubjectController` (index, create, store, edit, update, deactivate)
    - Create `StoreSubjectRequest` and `UpdateSubjectRequest`: validate unique name and code, required fields
    - Create `ClassArmSubjectController` (index, store, destroy): VP_Academics assigns subjects to class-arms
    - Create `StoreClassArmSubjectRequest`: validate unique (class_arm_id, subject_id, session_id, term_id)
    - Create Blade views: `admin/subjects/index.blade.php`, `admin/subjects/create.blade.php`, `admin/subjects/edit.blade.php`, `academic/subjects/assign.blade.php`
    - Add routes: subjects under `role:Super_Administrator`, assignment under `role:VP_Academics`
    - _Requirements: 4.1, 4.2, 4.3, 4.4, 4.5, 4.6, 4.7_

  - [~] 4.8 Create AJAX API endpoints for active session/term and class students
    - Create `Api/SessionController@active`: GET `/api/v1/sessions/active` — returns active session + term JSON
    - Create `Api/GradingController@index`: GET `/api/v1/grading-system` — returns current grade bands
    - Register routes in `routes/api.php` under `auth:web` middleware
    - _Requirements: 2.8, 19.4_

- [ ] 5. Phase 4 — Admission & Student Management
  - [~] 5.1 Implement Admission application form and listing
    - Create `AdmissionController` (index, create, store, show, approve, reject)
    - Create `StoreAdmissionRequest`: validate all required fields (personal, contact, guardian, medical, previous education), passport photo upload (image, max 2MB)
    - Create Blade views: `admin/students/create.blade.php` (multi-section admission form with Tailwind CSS), `admin/students/index.blade.php` (pending admissions list)
    - Add routes under `role:Super_Administrator` middleware group
    - _Requirements: 5.1, 5.2, 5.3, 5.4, 5.5, 5.9_

  - [ ]* 5.2 Write property test for Admission Required Field Validation (Property 5)
    - **Property 5: Admission Required Field Validation**
    - Generate admission form submissions with one or more required fields null/empty; assert validator rejects and identifies missing fields; assert valid submissions are accepted
    - **Validates: Requirements 5.9**

  - [~] 5.3 Implement AdmissionService with transactional approval
    - Create `AdmissionService` implementing `AdmissionServiceInterface`
    - Implement `generateAdmissionNumber()`: format `EHCA/YYYY/NNNN` with zero-padded sequence
    - Implement `generateStudentId()`: format `STU-YYYY-NNNN`
    - Implement `approve(AdmissionApplication $app, array $classData): Student` wrapped in `DB::transaction()`:
      1. Generate Admission_Number
      2. Generate Student_ID
      3. Create `Student` record
      4. Create `StudentGuardian` record
      5. Create `ParentAccount` + `User` (role: Parent) linked to parent email
      6. Create `StudentClassAssignment` for active session/term
      7. Create `LibraryCard` for the student
      8. On any failure: throw `AdmissionRollbackException` with step name, rollback all
    - _Requirements: 5.6, 5.7, 5.8, 5.10, 16.2_

  - [ ]* 5.4 Write property test for Admission Approval Transactional Atomicity (Property 6)
    - **Property 6: Admission Approval Transactional Atomicity**
    - Simulate failures at each step of admission approval; assert no partial records exist after any failure
    - **Validates: Requirements 5.10**

  - [~] 5.5 Implement Student Profile views and management
    - Create `StudentController` (index, show, edit, update) for Super_Administrator
    - Create `UpdateStudentRequest`: validate editable fields
    - Create Blade views: `admin/students/show.blade.php` (tabbed profile: Academic, Financial, Attendance, History, Discipline), `admin/students/edit.blade.php`
    - Implement `DisciplineRecordController` (store, update): roles Super_Administrator, Principal, VP_Administration
    - Create `StoreDisciplineRequest`: validate type, description, incident_date
    - Add AJAX endpoint: GET `/api/v1/students/search` — typeahead search by name/admission number
    - _Requirements: 6.1, 6.2, 6.3, 6.4, 6.5, 6.6_

- [ ] 6. Phase 5 — Staff Management
  - [~] 6.1 Implement Staff management CRUD
    - Create `StaffController` (index, create, store, show, edit, update, toggleActive)
    - Create `StoreStaffRequest`: validate unique email, required fields, photo upload; auto-generate Staff ID format `EHCA-STF-NNNN`
    - Create `UpdateStaffRequest`: validate editable fields, unique email excluding current record
    - Create Blade views: `admin/staff/index.blade.php`, `admin/staff/create.blade.php`, `admin/staff/edit.blade.php`, `admin/staff/show.blade.php`
    - Implement `toggleActive`: deactivate/activate account; deactivated staff cannot log in (`AccountActiveMiddleware`)
    - Log all staff record changes to `audit_logs` via `AuditService`
    - Add routes under `role:Super_Administrator` middleware group
    - _Requirements: 7.1, 7.2, 7.3, 7.4, 7.5, 7.6_

  - [ ]* 6.2 Write unit tests for Staff management
    - Test duplicate email is rejected with descriptive error
    - Test deactivated staff account is blocked from login
    - Test staff record changes are recorded in audit_logs
    - _Requirements: 7.4, 7.5, 7.6_

- [ ] 7. Phase 6 — Attendance Management
  - [~] 7.1 Implement Attendance recording for Teachers
    - Create `AttendanceController` (index, record, store, edit, update)
    - Create `StoreAttendanceRequest`: validate date within active term range, status enum values, student IDs belong to class-arm
    - Create `AttendanceService` implementing `AttendanceServiceInterface`:
      - `record(ClassArm $classArm, array $records, Carbon $date)`: upsert attendance records (update if exists, create if not) — idempotent
      - `calculatePercentage(Student $student, Term $term): float`: `round(present_days / total_days * 100, 2)`
      - `notifyAbsentParents(array $absentStudents)`: dispatch `AbsenceAlertJob` to queue
    - Create Blade views: `teacher/attendance/index.blade.php`, `teacher/attendance/record.blade.php` (class roster with status dropdowns, Alpine.js for quick mark-all)
    - Add AJAX endpoint: POST `/api/v1/attendance` — batch attendance submission
    - Add routes under `role:Teacher` middleware group
    - _Requirements: 8.1, 8.2, 8.3, 8.5, 8.6, 8.7_

  - [ ]* 7.2 Write property test for Attendance Percentage Calculation (Property 7)
    - **Property 7: Attendance Percentage Calculation**
    - Generate random (present_days, total_days) pairs where 0 ≤ present ≤ total and total > 0; assert `AttendanceService::calculatePercentage` equals `round(present/total*100, 2)`
    - **Validates: Requirements 6.3**

  - [ ]* 7.3 Write property test for Attendance Submission Idempotence (Property 8)
    - **Property 8: Attendance Submission Idempotence**
    - Submit attendance for same (class_arm, date) twice with different statuses; assert exactly one record per student exists after second submission
    - **Validates: Requirements 8.3**

  - [~] 7.4 Create AbsenceAlertJob and queue configuration
    - Create `Jobs/AbsenceAlertJob`: dispatches `AbsenceAlertNotification` to parent via SMS and email
    - Create `Notifications/AbsenceAlertNotification`: implements `toMail()` and `toSms()` channels
    - Configure queue worker with `database` driver; set `QUEUE_CONNECTION=database` in `.env`
    - Log notification attempts to `notification_logs` table
    - _Requirements: 8.5, 14.2, 14.6_

- [ ] 8. Phase 7 — Examinations & Continuous Assessment
  - [~] 8.1 Implement Score entry for Teachers
    - Create `ScoreController` (index, entry, store, update) for Teachers
    - Create `StoreScoreRequest`: validate assignment ∈ [0,10], class_test ∈ [0,10], project ∈ [0,10], mid_term_test ∈ [0,10], examination ∈ [0,60]; return descriptive error per component on violation
    - Create `GradeService` implementing `GradeServiceInterface`:
      - `calculateGrade(float $totalScore): GradeBand`: look up active grade band
      - `calculatePosition(Student $student, Subject $subject, ClassArm $arm, Term $term): int`: rank by total_score DESC, ties share position
      - `recalculateTermGrades(Term $term)`: bulk recalculate after grading system update
    - Create Blade views: `teacher/scores/entry.blade.php` (score sheet table per class-arm/subject, inline editing with Alpine.js), `academic/scores/index.blade.php`
    - Add AJAX endpoints: GET `/api/v1/students/{id}/scores`, POST `/api/v1/scores`
    - Log score submissions to `audit_logs` with teacher identity and timestamp
    - _Requirements: 9.1, 9.2, 9.3, 9.4, 9.5, 9.6, 9.8_

  - [ ]* 8.2 Write property test for Score Total Calculation (Property 9)
    - **Property 9: Score Total Calculation**
    - Generate random valid score tuples; assert `total_score` equals sum of all five components
    - **Validates: Requirements 9.2**

  - [ ]* 8.3 Write property test for Student Position Ranking Invariant (Property 10)
    - **Property 10: Student Position Ranking Invariant**
    - Generate random sets of student scores; assert positions are in [1,N], assigned in descending score order, ties share position
    - **Validates: Requirements 9.4**

  - [ ]* 8.4 Write property test for Score Component Range Validation (Property 11)
    - **Property 11: Score Component Range Validation**
    - Generate out-of-range values for each component; assert validator rejects with descriptive error identifying component and maximum; assert in-range values are accepted
    - **Validates: Requirements 9.6**

  - [~] 8.5 Implement VP_Academics score approval workflow
    - Create `ScoreApprovalController` (index, approve, bulkApprove) for VP_Academics
    - Create Blade views: `academic/scores/index.blade.php` (pending approvals list), `academic/scores/review.blade.php`
    - Implement `approve` action: set `is_approved = true`, `approved_by`, `approved_at` on `student_scores`
    - Add Teacher remarks entry: `RemarksController` (store, update) — `teacher/remarks/index.blade.php`
    - _Requirements: 9.7, 9.9_

- [ ] 9. Phase 8 — Grading System
  - [~] 9.1 Implement Grading System management
    - Create `GradingSystemController` (index, edit, update) for Super_Administrator
    - Create `UpdateGradingSystemRequest`: validate grade bands are contiguous, non-overlapping, cover [0,100] exactly; reject in real time (AJAX validation endpoint)
    - Create AJAX endpoint: GET `/api/v1/grading-system` — returns current active grade bands
    - Create Blade views: `admin/grading/index.blade.php` (editable grade band table with live conflict detection via Alpine.js + Axios), `admin/grading/edit.blade.php`
    - On successful update: call `GradeService::recalculateTermGrades()` for active term; flag existing records for recalculation
    - _Requirements: 10.1, 10.2, 10.3, 10.4, 10.5_

  - [ ]* 9.2 Write property test for Grade Band Coverage and Non-Overlap Invariant (Property 12)
    - **Property 12: Grade Band Coverage and Non-Overlap Invariant**
    - Generate random grade band configurations; assert valid configs (covering [0,100] with no gaps/overlaps) are accepted; assert invalid configs are rejected
    - **Validates: Requirements 10.4, 10.5**

- [ ] 10. Phase 9 — Report Card Management
  - [~] 10.1 Implement ReportService and report card generation
    - Create `ReportService` implementing `ReportServiceInterface`:
      - `generateReportCard(Student $student, Term $term): ReportCard`: aggregate scores, attendance, grade, position; check all scores are approved; throw descriptive error if unapproved records exist
      - `exportPdf(string $view, array $data): string`: use DomPDF to render Blade view to PDF, store in `storage/app/report-cards/`, return file path
    - Create `ReportCardController` (index, generate, review, approve, download) for Principal/VP_Academics
    - Create `ApproveReportCardRequest`: validate principal_comment, promotion_status
    - Create Blade views: `academic/report-cards/index.blade.php`, `academic/report-cards/review.blade.php`, `academic/report-cards/approve.blade.php`
    - Create print view: `reports/report-card.blade.php` — includes school logo, name ("ECWA Hills Christian Academy"), address ("8, Tennessee Crescent, Off Panama Street, Maitama, Abuja"), phones (+234 818 502 3677, +234 806 330 3981), motto ("Walk in Wisdom"), all required sections
    - _Requirements: 11.1, 11.2, 11.3, 11.5, 11.6_

  - [~] 10.2 Implement Parent report card download and notification
    - Create `Parent/ReportCardController` (show, download): verify parent is linked to student, report card is approved
    - Create Blade view: `parent/report-cards/show.blade.php`
    - Create `Notifications/ReportCardReadyNotification`: send email to parent when report card is approved
    - Dispatch notification from `ReportCardController@approve`
    - _Requirements: 11.3, 11.4, 14.3_

  - [ ]* 10.3 Write unit tests for report card generation
    - Test report card is blocked when unapproved scores exist (correct error message)
    - Test approved report card contains all required fields (school info, student info, scores, attendance, remarks)
    - Test PDF is generated and stored at correct path
    - _Requirements: 11.1, 11.5, 11.6_

- [~] 11. Checkpoint — Academic modules complete
  - Run full test suite; verify score calculations, grade assignments, and report card generation
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 12. Phase 10 — Fee Structure & Payment/Billing
  - [~] 12.1 Implement Fee Structure management
    - Create `FeeStructureController` (index, create, store, edit, update) for Super_Administrator/Bursar
    - Create `StoreFeeStructureRequest`: validate non-negative amounts for all fee items, required class/session/term
    - Create `FeeService` implementing `FeeServiceInterface`:
      - `generateInvoices(FeeStructure $structure): Collection`: create `Invoice` records for all students in the class for active session/term; use `DB::transaction()`
      - `recordPayment(Invoice $invoice, array $paymentData): Receipt`: update `amount_paid`, recalculate `outstanding_balance`, update status, generate receipt number, create `Payment` record; use `DB::transaction()`
      - `reversePayment(Payment $payment, string $reason): void`: set `is_reversed = true`, deduct from `amount_paid`, update invoice status; log to `audit_logs`
    - Create Blade views: `finance/fee-structures/index.blade.php`, `finance/fee-structures/create.blade.php`, `finance/fee-structures/edit.blade.php`
    - On fee structure update after invoices exist: recalculate affected invoices, notify Bursar
    - _Requirements: 12.1, 12.2, 12.3, 12.4, 12.5, 12.6_

  - [ ]* 12.2 Write property test for Non-Positive Amount Rejection (Property 13)
    - **Property 13: Non-Positive Amount Rejection**
    - Generate fee amounts ≤ 0 and payment amounts ≤ 0; assert validator rejects with descriptive error; assert amounts > 0 are accepted
    - **Validates: Requirements 12.5, 13.7**

  - [~] 12.3 Implement Payment recording and receipt generation
    - Create `PaymentController` (index, create, store, reverse) for Bursar
    - Create `StorePaymentRequest`: validate amount > 0, payment_date, payment_method enum, reference_number; reject zero/negative amounts
    - Create `PaymentReversalRequest`: validate reversal_reason required
    - Create Blade views: `finance/payments/create.blade.php` (student search + invoice selection via AJAX), `finance/payments/index.blade.php`
    - Create print view: `reports/receipt.blade.php` — school header, payment details, receipt number
    - Add AJAX endpoints: GET `/api/v1/invoices/{studentId}`, POST `/api/v1/payments`
    - Log all payment and reversal events to `audit_logs`
    - _Requirements: 13.1, 13.2, 13.5, 13.7, 13.8_

  - [ ]* 12.4 Write property test for Payment Balance Update Correctness (Property 14)
    - **Property 14: Payment Balance Update Correctness**
    - Generate random (invoice_balance B, payment P) where 0 < P ≤ B; assert outstanding_balance = B - P, receipt exists, status is Paid if B-P=0 else Partial
    - **Validates: Requirements 13.2**

  - [~] 12.5 Implement Parent invoice and receipt views
    - Create `Parent/InvoiceController` (index, show, download): verify parent-student link
    - Create Blade views: `parent/invoices/index.blade.php`, `parent/invoices/show.blade.php`
    - PDF download for invoices and receipts using DomPDF
    - Create `Notifications/FeeReminderNotification`: SMS to parent for outstanding balance
    - _Requirements: 13.3, 13.4, 14.2_

- [ ] 13. Phase 11 — Communication & Notifications
  - [~] 13.1 Implement Announcement management
    - Create `AnnouncementController` (index, create, store, edit, update, publish) for Principal/Super_Administrator
    - Create `StoreAnnouncementRequest`: validate title, body, target_audience enum
    - Create `NotificationService` implementing `NotificationServiceInterface`:
      - `sendAnnouncement(Announcement $announcement)`: dispatch `AnnouncementNotification` to all target users via email
      - `sendAbsenceAlert(Student $student, Carbon $date)`: dispatch SMS + email to parent
      - `sendFeeReminder(Student $student, Invoice $invoice)`: dispatch SMS to parent
      - `sendReportCardReady(Student $student, Term $term)`: dispatch email to parent
    - Create Blade views: `admin/announcements/index.blade.php` (all roles can view), `admin/announcements/create.blade.php`
    - Create `parent/announcements/index.blade.php` for Parent portal
    - Log announcement publication to `audit_logs`
    - _Requirements: 14.1, 14.2, 14.3, 14.4_

  - [~] 13.2 Implement notification settings and failure logging
    - Create `NotificationSettingsController` (index, update) for Super_Administrator only
    - Create `UpdateNotificationSettingsRequest`: validate SMS provider credentials, email settings
    - Store settings in `system_settings` table (keys: `sms_provider`, `sms_api_key`, `mail_host`, etc.)
    - Create AJAX endpoint: POST `/api/v1/notifications/test` — test notification config
    - On notification failure: log to `notification_logs` with error details; retry once via `RetryFailedNotificationJob`
    - Create Blade view: `admin/settings/notifications.blade.php`
    - _Requirements: 14.5, 14.6_

  - [ ]* 13.3 Write unit tests for notification dispatch
    - Use `Notification::fake()` to assert `AbsenceAlertNotification` is dispatched when student marked absent
    - Use `Mail::fake()` to assert `ReportCardReadyNotification` is dispatched on report card approval
    - Test notification failure is logged to `notification_logs` with correct fields
    - _Requirements: 14.2, 14.3, 14.6_

- [ ] 14. Phase 12 — Promotion & Graduation
  - [~] 14.1 Implement PromotionService and recommendation engine
    - Create `PromotionService` implementing `PromotionServiceInterface`:
      - `recommend(Student $student, Session $session): PromotionOutcome`: evaluate average score, attendance percentage, outstanding balance; return recommended outcome (Promoted/Repeated/Graduated)
      - `approve(Student $student, PromotionOutcome $outcome, ?string $overrideReason): void`: wrapped in `DB::transaction()`:
        1. Create `PromotionRecord`
        2. Update `StudentClassAssignment` (new class-arm for next session)
        3. Update `ReportCard` promotion_status
        4. For JSS3 graduates: set student status to `Graduated`, remove from active class lists
        5. Log override reason to `audit_logs` if overridden
    - _Requirements: 15.1, 15.2, 15.3, 15.4, 15.5_

  - [~] 14.2 Implement Promotion management views
    - Create `PromotionController` (index, recommend, approve, bulkApprove) for Principal
    - Create `ApprovePromotionRequest`: validate outcome enum, override_reason when overriding, fee_balance_acknowledged when balance exists
    - Create Blade views: `admin/promotions/index.blade.php` (list students with recommended outcomes, fee flags), `admin/promotions/approve.blade.php`
    - Flag students with outstanding fee balance; require explicit acknowledgement checkbox before approval
    - Add routes under `role:Principal` middleware group
    - _Requirements: 15.1, 15.5, 15.6_

  - [ ]* 14.3 Write unit tests for promotion recommendation
    - Test JSS3 student with passing scores, good attendance, zero balance → recommended Graduated
    - Test student with outstanding balance → flagged, requires acknowledgement
    - Test override reason is recorded in audit_logs
    - _Requirements: 15.1, 15.5, 15.6_

- [ ] 15. Phase 13 — Library Management
  - [~] 15.1 Implement Library catalogue and borrowing management
    - Create `LibraryBookController` (index, create, store, edit, update) for authorized staff
    - Create `StoreLibraryBookRequest`: validate title, author, total_quantity > 0, available_quantity ≤ total_quantity
    - Create `BookBorrowingController` (index, create, store, return, overdue)
    - Create `StoreBorrowingRequest`: validate library_card is active, book available_quantity > 0 (reject with descriptive error if 0), borrow_date, expected_return_date
    - Create `ReturnBookRequest`: validate actual_return_date, fine_amount ≥ 0
    - Implement borrow: decrement `available_quantity`; implement return: increment `available_quantity`, set `is_returned = true`, `actual_return_date`
    - Create Blade views: `library/books/index.blade.php`, `library/books/create.blade.php`, `library/books/edit.blade.php`, `library/borrowings/index.blade.php`, `library/borrowings/create.blade.php`, `library/overdue/index.blade.php`
    - Add AJAX endpoint: GET `/api/v1/library/overdue`
    - _Requirements: 16.1, 16.2, 16.3, 16.4, 16.5, 16.6, 16.7_

  - [ ]* 15.2 Write property test for Library Book Availability Enforcement (Property 15)
    - **Property 15: Library Book Availability Enforcement**
    - Generate books with available_quantity = 0; assert borrow attempt is rejected with descriptive error and available_quantity remains 0
    - **Validates: Requirements 16.7**

- [ ] 16. Phase 14 — Inventory Management
  - [~] 16.1 Implement Inventory management
    - Create `InventoryController` (index, create, store, edit, update, decommission) for Super_Administrator
    - Create `StoreInventoryRequest`: validate name, category enum, quantity ≥ 0, condition enum, acquisition_date
    - Create `UpdateInventoryRequest`: validate editable fields
    - Implement `decommission`: set condition to `Decommissioned`, set `decommissioned_at = today()`; retain record
    - Create Blade views: `inventory/items/index.blade.php` (filterable by category/condition), `inventory/items/create.blade.php`, `inventory/items/edit.blade.php`
    - _Requirements: 17.1, 17.2, 17.3, 17.4_

- [ ] 17. Phase 15 — Transport Management
  - [~] 17.1 Implement Transport route and allocation management
    - Create `TransportRouteController` (index, create, store, edit, update) for Super_Administrator
    - Create `StoreTransportRouteRequest`: validate vehicle_registration, vehicle_type, driver_name, driver_phone, route_name
    - Create `TransportAllocationController` (index, create, store, destroy) for Super_Administrator
    - Create `StoreTransportAllocationRequest`: validate student_id exists, transport_route_id exists in registry (reject with descriptive error if not), session_id, UNIQUE(student_id, session_id)
    - Create Blade views: `transport/routes/index.blade.php`, `transport/routes/create.blade.php`, `transport/routes/edit.blade.php`, `transport/allocations/index.blade.php`, `transport/allocations/create.blade.php`
    - _Requirements: 18.1, 18.2, 18.3, 18.4, 18.5_

- [ ] 18. Phase 16 — Dashboard
  - [~] 18.1 Implement role-specific Dashboard controllers and views
    - Create `DashboardController` with role-branching: Super_Administrator/Principal → full metrics; Teacher → class attendance + recent scores; Parent → child attendance + balance + announcements
    - Create AJAX endpoint: GET `/api/v1/dashboard/metrics` — returns live counters (total students, teachers, parents, active classes, term revenue, outstanding fees, attendance stats, best performers, recent payments, recent admissions)
    - Create Blade views: `dashboard/admin.blade.php` (stat cards, charts via Alpine.js + Axios polling), `dashboard/teacher.blade.php`, `dashboard/parent.blade.php`
    - Display active session and term prominently on all dashboard views; show placeholder when none active
    - Implement 5-minute auto-refresh for dashboard metrics via Alpine.js `$interval`
    - _Requirements: 19.1, 19.2, 19.3, 19.4, 19.5_

- [ ] 19. Phase 17 — Reports & Analytics
  - [~] 19.1 Implement academic reports
    - Create `AcademicReportController` (classPerformance, subjectPerformance, studentProgress) for Principal/VP_Academics
    - Create `ClassPerformanceExport`, `SubjectPerformanceExport`, `StudentProgressExport` (Maatwebsite/Laravel-Excel)
    - Create Blade views: `reports/academic/class-performance.blade.php`, `reports/academic/subject-performance.blade.php`, `reports/academic/student-progress.blade.php`
    - Implement filter form: session, term, class, arm dropdowns
    - PDF export via DomPDF; XLSX export via Laravel-Excel
    - Log report generation to `audit_logs`
    - _Requirements: 20.1, 20.4, 20.5, 20.6_

  - [~] 19.2 Implement financial reports
    - Create `FinancialReportController` (revenue, debtors, paymentAnalysis) for Bursar/Principal
    - Create `RevenueExport`, `DebtorsExport`, `PaymentAnalysisExport` (Maatwebsite/Laravel-Excel)
    - Create Blade views: `finance/reports/collection.blade.php`, `finance/reports/debtors.blade.php`
    - Daily Collection Report, Monthly Collection Report, Outstanding Debtors Report
    - _Requirements: 13.6, 20.2, 20.4, 20.5_

  - [~] 19.3 Implement administrative reports
    - Create `AdminReportController` (attendance, enrollment, promotion, graduation) for Principal/VP_Administration
    - Create corresponding Excel export classes
    - Create Blade views: `reports/administrative/` (attendance, enrollment, promotion, graduation)
    - _Requirements: 8.4, 17.5, 20.3, 20.4, 20.5_

- [ ] 20. Phase 18 — Audit Log & System Configuration
  - [~] 20.1 Implement AuditService and audit log viewer
    - Create `AuditService` implementing `AuditServiceInterface`:
      - `log(string $action, Model $record, array $before, array $after): void`: insert into `audit_logs` with user_id, action_type, model_type, model_id, before_values (JSON), after_values (JSON), ip_address, user_agent
    - Bind `AuditService` in `AppServiceProvider`
    - Create `AuditLogController` (index) for Super_Administrator with search/filter: user, action_type, date range, affected record
    - Create Blade view: `admin/audit-log/index.blade.php` (filterable, paginated table)
    - _Requirements: 21.1, 21.2, 21.3_

  - [~] 20.2 Implement System Settings and backup
    - Create `SystemSettingsController` (index, update) for Super_Administrator
    - Create `UpdateSystemSettingsRequest`: validate school name, logo upload, address, contact details, notification credentials
    - Create `BackupController` (create, download): generate timestamped MySQL dump via `mysqldump`, store in `storage/app/backups/`, log to `audit_logs`
    - Create Blade view: `admin/settings/index.blade.php` (tabbed: General, Notifications, Backup)
    - _Requirements: 21.4, 21.5, 21.6_

- [ ] 21. Phase 19 — Security Hardening
  - [~] 21.1 Implement account lockout and security middleware
    - Implement account lockout in `LoginController`: after 5 consecutive failures, set `locked_at = now()`, dispatch `AccountLockedNotification` to Super_Administrator
    - Create `AccountLockedNotification`: email to Super_Administrator with locked user details
    - Add `ThrottleRequests` middleware to login route (max 10 attempts per minute per IP)
    - Implement CSRF protection on all POST/PUT/DELETE routes (Laravel default + verify in tests)
    - Add XSS sanitization: use `htmlspecialchars` in Blade (default) + `strip_tags` in Form Requests for text inputs
    - Add Content Security Policy header via middleware
    - Implement HTTPS redirect middleware for production environment
    - _Requirements: 22.3, 22.4, 22.7, 22.8_

  - [ ]* 21.2 Write property test for Password Complexity Validation (Property 16)
    - **Property 16: Password Complexity Validation**
    - Generate random password strings; assert validator accepts iff length ≥ 8, has uppercase, lowercase, digit, and special char; assert rejection for any single failing rule
    - **Validates: Requirements 22.2**

  - [ ]* 21.3 Write property test for Account Lockout State Machine (Property 17)
    - **Property 17: Account Lockout State Machine**
    - Simulate exactly 5 consecutive failed login attempts; assert account is locked; assert fewer than 5 failures leave account unlocked
    - **Validates: Requirements 22.3**

  - [~] 21.4 Create custom HTTP error views
    - Create Blade views: `errors/401.blade.php`, `errors/403.blade.php`, `errors/404.blade.php`, `errors/419.blade.php`, `errors/422.blade.php`, `errors/429.blade.php`, `errors/500.blade.php`
    - All error views use `layouts/auth.blade.php` shell with Tailwind CSS styling and school branding
    - _Requirements: 22.1, 22.7_

  - [~] 21.5 Implement custom exception handler
    - Register custom exception classes in `app/Exceptions/Handler.php`: `AdmissionRollbackException`, `DuplicateAssignmentException`, `GradingConflictException`, `InsufficientStockException`, `InvalidPaymentException`, `NotificationDeliveryException`
    - Map each exception to a user-friendly error message; log technical details to Laravel log
    - Return JSON for AJAX requests (HTTP 422/400/409), redirect with flash for Blade forms
    - _Requirements: 5.10, 9.6, 10.5, 13.7, 16.7_

- [~] 22. Checkpoint — All modules complete
  - Run `php artisan migrate:fresh --seed` on clean database
  - Run full test suite: `php artisan test`
  - Verify all 9 class-arm combinations exist, default grade bands cover [0,100], Super_Administrator has all permissions
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 23. Phase 20 — Property-Based Tests
  - [~] 23.1 Write property test for RBAC Enforcement (Property 1)
    - Create `tests/Property/RbacPropertyTest.php`
    - Generate random (user_role, feature_route) pairs; assert access is granted iff role has permission; assert denied for all other roles
    - Tag: `// Feature: ehca-school-management-system, Property 1: RBAC Enforcement`
    - **Validates: Requirements 1.1, 1.4**

  - [ ]* 23.2 Write remaining property tests suite
    - Create `tests/Property/SessionInvariantTest.php` — Property 2 (single active session/term)
    - Create `tests/Property/DateValidationTest.php` — Property 3 (term date ordering)
    - Create `tests/Property/DuplicateRejectionTest.php` — Property 4 (duplicate class-arm)
    - Create `tests/Property/AdmissionValidationTest.php` — Properties 5 & 6 (admission validation + atomicity)
    - Create `tests/Property/AttendancePropertyTest.php` — Properties 7 & 8 (percentage + idempotence)
    - Create `tests/Property/ScorePropertyTest.php` — Properties 9, 10, 11 (total, ranking, range)
    - Create `tests/Property/GradingPropertyTest.php` — Property 12 (grade band coverage)
    - Create `tests/Property/AmountValidationTest.php` — Property 13 (non-positive amounts)
    - Create `tests/Property/PaymentPropertyTest.php` — Property 14 (balance update)
    - Create `tests/Property/LibraryPropertyTest.php` — Property 15 (book availability)
    - Create `tests/Property/SecurityPropertyTest.php` — Properties 16 & 17 (password complexity + lockout)
    - Each test uses `repeat(100, fn() => ...)` with Faker-generated inputs
    - Each test tagged with `// Feature: ehca-school-management-system, Property N: <property_text>`
    - **Validates: Requirements 1.1, 1.4, 2.3, 2.4, 2.7, 3.5, 5.9, 5.10, 6.3, 8.3, 9.2, 9.4, 9.6, 10.4, 10.5, 12.5, 13.2, 13.7, 16.7, 22.2, 22.3**

  - [~] 23.3 Write unit and feature test suite
    - Create `tests/Unit/Services/AdmissionServiceTest.php`: test approval flow, rollback on failure, number generation
    - Create `tests/Unit/Services/AttendanceServiceTest.php`: test percentage calculation edge cases (0 days, 100%)
    - Create `tests/Unit/Services/GradeServiceTest.php`: test grade lookup, position ranking with ties
    - Create `tests/Unit/Services/FeeServiceTest.php`: test invoice generation, payment recording, reversal
    - Create `tests/Unit/Services/PromotionServiceTest.php`: test recommendation algorithm, graduation logic
    - Create `tests/Unit/Models/InvoiceTest.php`: test outstanding_balance computed column
    - Create `tests/Feature/Auth/LoginTest.php`: test login success, failure, session expiry redirect
    - Create `tests/Feature/Auth/AccountLockoutTest.php`: test lockout after 5 failures, Super_Admin notification
    - Create `tests/Feature/Admin/SessionManagementTest.php`: test session activation, deactivation
    - Create `tests/Feature/Admin/AdmissionTest.php`: test full admission approval flow
    - Create `tests/Feature/Academic/ScoreEntryTest.php`: test score submission, approval workflow
    - Create `tests/Feature/Academic/GradingSystemTest.php`: test grade band update, recalculation trigger
    - Create `tests/Feature/Finance/PaymentTest.php`: test payment recording, reversal, receipt generation
    - _Requirements: 1.1–22.8 (comprehensive coverage)_

- [~] 24. Final Checkpoint — All tests pass
  - Run `php artisan test --coverage` and verify all property tests, unit tests, and feature tests pass
  - Verify smoke tests: 9 class-arm combinations exist, grade bands cover [0,100], Super_Administrator has all permissions
  - Ensure all tests pass, ask the user if questions arise.

---

## Notes

- Tasks marked with `*` are optional and can be skipped for a faster MVP delivery
- Each task references specific requirements for full traceability
- All Blade views use Tailwind CSS exclusively — no Bootstrap
- All forms use Alpine.js for interactivity and Axios for AJAX calls
- Property tests use `repeat(100, fn() => ...)` with Faker-generated inputs per the design's testing strategy
- Checkpoints ensure incremental validation at phase boundaries
- The `DB::transaction()` pattern is mandatory for all multi-step write operations (admission, payment, promotion)
- Spatie Laravel-Permission handles all RBAC; policies handle fine-grained authorization
- DomPDF renders all PDFs from Blade views; Maatwebsite/Laravel-Excel handles all XLSX exports

## Task Dependency Graph

```json
{
  "waves": [
    {
      "id": 0,
      "tasks": ["1.1", "1.2"]
    },
    {
      "id": 1,
      "tasks": ["1.3", "1.4", "1.5"]
    },
    {
      "id": 2,
      "tasks": ["1.6"]
    },
    {
      "id": 3,
      "tasks": ["1.7"]
    },
    {
      "id": 4,
      "tasks": ["2.1", "2.3"]
    },
    {
      "id": 5,
      "tasks": ["2.2", "2.4", "2.5", "2.6"]
    },
    {
      "id": 6,
      "tasks": ["4.1", "4.2", "4.5", "4.7", "4.8"]
    },
    {
      "id": 7,
      "tasks": ["4.3", "4.4", "4.6", "5.1", "6.1"]
    },
    {
      "id": 8,
      "tasks": ["5.2", "5.3", "6.2"]
    },
    {
      "id": 9,
      "tasks": ["5.4", "5.5"]
    },
    {
      "id": 10,
      "tasks": ["7.1", "8.1"]
    },
    {
      "id": 11,
      "tasks": ["7.2", "7.3", "7.4", "8.2", "8.3", "8.4", "8.5"]
    },
    {
      "id": 12,
      "tasks": ["9.1"]
    },
    {
      "id": 13,
      "tasks": ["9.2", "10.1"]
    },
    {
      "id": 14,
      "tasks": ["10.2", "10.3"]
    },
    {
      "id": 15,
      "tasks": ["12.1", "13.1"]
    },
    {
      "id": 16,
      "tasks": ["12.2", "12.3", "13.2"]
    },
    {
      "id": 17,
      "tasks": ["12.4", "12.5", "13.3"]
    },
    {
      "id": 18,
      "tasks": ["14.1", "15.1", "16.1", "17.1"]
    },
    {
      "id": 19,
      "tasks": ["14.2", "14.3", "15.2"]
    },
    {
      "id": 20,
      "tasks": ["18.1"]
    },
    {
      "id": 21,
      "tasks": ["19.1", "19.2", "19.3"]
    },
    {
      "id": 22,
      "tasks": ["20.1", "20.2"]
    },
    {
      "id": 23,
      "tasks": ["21.1", "21.4", "21.5"]
    },
    {
      "id": 24,
      "tasks": ["21.2", "21.3"]
    },
    {
      "id": 25,
      "tasks": ["23.1", "23.3"]
    },
    {
      "id": 26,
      "tasks": ["23.2"]
    }
  ]
}
```
