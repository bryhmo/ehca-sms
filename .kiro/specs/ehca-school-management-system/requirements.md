# Requirements Document

## Introduction

The ECWA Hills Christian Academy School Management System (EHCA-SMS) is a centralized web-based platform for ECWA Hills Christian Academy (also known as ECWA Basic School), located at 8, Tennessee Crescent, Off Panama Street, Maitama, Abuja. The school's motto is "Walk in Wisdom."

EHCA-SMS shall manage all academic, administrative, financial, communication, and reporting activities of the school. The system shall eliminate manual record-keeping and provide a digital environment where administrators, teachers, parents, bursary staff, and management can efficiently perform their responsibilities.

The system shall support the complete life cycle of a student from admission into JSS1 through promotion to JSS2, JSS3, graduation, transfer, or withdrawal. The school operates as a Basic School with Junior Secondary School classes (JSS1–JSS3) and follows a three-term academic calendar (First Term, Second Term, Third Term).

The platform shall be built on Laravel 12, PHP 8.2, MySQL, Blade Templates, Tailwind CSS, JavaScript, and AJAX, with Role-Based Access Control (RBAC), and shall be responsive across desktop computers, tablets, and mobile phones.

---

## Glossary

- **EHCA-SMS**: ECWA Hills Christian Academy School Management System — the web-based platform described in this document.
- **EHCA**: ECWA Hills Christian Academy — the school that owns and operates the system.
- **Session**: An academic year (e.g., 2025/2026). Only one session may be active at a time.
- **Term**: A subdivision of a session (First Term, Second Term, Third Term). Only one term may be active at a time.
- **Class**: A year group (JSS1, JSS2, JSS3).
- **Arm**: A subdivision of a class (A, B, C).
- **Student**: A learner enrolled at EHCA and assigned to a class and arm.
- **Staff**: Any employee of EHCA recorded in the system.
- **Teacher**: A staff member assigned to teach one or more subjects.
- **Parent**: A guardian with portal access linked to one or more student accounts.
- **Super_Administrator**: The highest-privilege system user with unrestricted access.
- **Principal**: The head of the school with oversight of all academic and administrative activities.
- **VP_Academics**: Vice Principal Academics — oversees academic operations.
- **VP_Administration**: Vice Principal Administration — oversees administrative operations.
- **Bursar**: The financial officer responsible for fee management and payment recording.
- **Admission_Number**: A unique identifier automatically generated upon student admission approval.
- **Student_ID**: A unique system identifier automatically generated upon student admission approval.
- **CA**: Continuous Assessment — the aggregate of Assignment, Class Test, Project, and Mid-Term Test scores.
- **Report_Card**: The official academic performance document issued to a student per term.
- **Invoice**: A fee billing document issued to a parent or student.
- **Receipt**: A payment confirmation document issued after a payment is recorded.
- **RBAC**: Role-Based Access Control — the mechanism that restricts system access based on user roles.
- **Promotion**: The advancement of a student from one class to the next (JSS1→JSS2, JSS2→JSS3).
- **Graduation**: The completion of JSS3 and exit from the school.
- **Audit_Log**: A system-maintained record of all significant actions performed by users.
- **Dashboard**: The role-specific landing page displaying key metrics and summaries.
- **Library_Card**: A digital record linking a student to the library borrowing system.
- **Validator**: The system component responsible for validating input data before processing.
- **Notification_Service**: The system component responsible for sending SMS and email notifications.
- **Report_Engine**: The system component responsible for generating and exporting reports.
- **Fee_Structure**: The set of fee types and amounts applicable to a specific class for a session/term.
- **Grading_System**: The configurable set of grade boundaries and labels used to evaluate student scores.

---

## Requirements

### Requirement 1: User Role and Access Control Management

**User Story:** As a Super_Administrator, I want to manage user roles and permissions, so that every user can only access the features relevant to their responsibilities.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL enforce Role-Based Access Control (RBAC) for all system features, restricting access based on the authenticated user's assigned role.
2. THE EHCA-SMS SHALL support the following roles: Super_Administrator, Principal, VP_Academics, VP_Administration, Bursar, Teacher, and Parent.
3. WHEN a Super_Administrator creates a staff account, THE EHCA-SMS SHALL require assignment of exactly one role from the supported role list.
4. WHEN a user attempts to access a feature not permitted by their role, THE EHCA-SMS SHALL deny access and display an authorization error message.
5. THE Super_Administrator SHALL have unrestricted access to every feature in the system.
6. WHEN a user's role is changed by a Super_Administrator, THE EHCA-SMS SHALL apply the new permissions immediately upon the user's next authenticated request.
7. THE EHCA-SMS SHALL maintain an Audit_Log entry for every role assignment and role change, recording the acting user, target user, old role, new role, and timestamp.

---

### Requirement 2: Academic Session and Term Management

**User Story:** As a Super_Administrator, I want to create and manage academic sessions and terms, so that all school activities are organized within the correct time period.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL support the creation of unlimited academic sessions, each identified by a unique year-range label (e.g., 2025/2026).
2. WHEN a Super_Administrator creates a session, THE EHCA-SMS SHALL require the definition of three terms: First Term, Second Term, and Third Term, each with an opening date and a closing date.
3. THE EHCA-SMS SHALL enforce that only one session is active at any given time.
4. THE EHCA-SMS SHALL enforce that only one term is active at any given time.
5. WHEN a Super_Administrator activates a session, THE EHCA-SMS SHALL deactivate the previously active session; IF the deactivation of the previous session fails, THE EHCA-SMS SHALL still proceed with activating the new session.
6. WHEN a Super_Administrator activates a term, THE EHCA-SMS SHALL deactivate the previously active term within that session.
7. IF a Super_Administrator attempts to set a term's closing date earlier than its opening date, THEN THE EHCA-SMS SHALL reject the input and display a descriptive validation error.
8. THE EHCA-SMS SHALL display the currently active session and term prominently on the Dashboard for all authenticated users; WHERE no session or term is currently active, THE EHCA-SMS SHALL display placeholder text indicating that no active session or term exists.

---

### Requirement 3: Class and Arm Management

**User Story:** As a Super_Administrator, I want to manage classes and arms, so that students can be organized into the correct academic groups.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL support three classes: JSS1, JSS2, and JSS3.
2. EACH class SHALL contain three arms: A, B, and C, resulting in nine class-arm combinations (JSS1A, JSS1B, JSS1C, JSS2A, JSS2B, JSS2C, JSS3A, JSS3B, JSS3C).
3. WHEN a Super_Administrator creates a class-arm combination, THE EHCA-SMS SHALL store it and make it available for student assignment; IF the storage operation fails, THEN THE EHCA-SMS SHALL detect the failure and notify the Super_Administrator with a descriptive error message.
4. THE EHCA-SMS SHALL allow a Super_Administrator to assign a Teacher as the class teacher for a specific class-arm in a given session and term.
5. IF a Super_Administrator attempts to create a duplicate class-arm combination, THEN THE EHCA-SMS SHALL reject the request and display a descriptive error message.

---

### Requirement 4: Subject Management

**User Story:** As a Super_Administrator, I want to manage the list of subjects offered at EHCA, so that teachers and students are assigned to the correct subjects.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL maintain a subject registry containing at minimum: English Language, Mathematics, Basic Science, Basic Technology, Social Studies, Civic Education, Computer Studies, Agricultural Science, Business Studies, Christian Religious Studies, French, Cultural and Creative Arts, Physical and Health Education, and Home Economics.
2. THE Super_Administrator SHALL be able to add new subjects to the subject registry at any time.
3. THE Super_Administrator SHALL be able to deactivate subjects from the subject registry, preventing their assignment to classes or teachers.
4. WHEN a subject is deactivated, THE EHCA-SMS SHALL retain all historical records associated with that subject.
5. THE VP_Academics SHALL be able to assign subjects to specific class-arm combinations for the active session and term.
6. THE VP_Academics SHALL be able to assign a Teacher to a subject within a specific class-arm for the active session and term.
7. IF a VP_Academics attempts to assign the same subject to the same class-arm more than once in the same session and term, THEN THE EHCA-SMS SHALL reject the duplicate assignment and display a descriptive error message.

---

### Requirement 5: Admission Management

**User Story:** As a Super_Administrator, I want to manage the student admission process, so that new students are enrolled with complete and accurate records.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL provide an admission form collecting the following personal information: Full Name, Passport Photograph, Gender, Date of Birth, Nationality, State of Origin, Local Government Area, and Religion.
2. THE EHCA-SMS SHALL collect the following contact information during admission: Home Address, Parent Phone Number, and Parent Email.
3. THE EHCA-SMS SHALL collect the following guardian information during admission: Father's Name, Father's Occupation, Mother's Name, Mother's Occupation, Guardian Name, and Guardian Phone Number.
4. THE EHCA-SMS SHALL collect the following medical information during admission: Blood Group, Genotype, Allergies, and Existing Medical Conditions.
5. THE EHCA-SMS SHALL collect the following previous education information during admission: Previous School, Last Class Completed, and Transfer Certificate.
6. WHEN a Super_Administrator approves an admission application, THE EHCA-SMS SHALL automatically generate a unique Admission_Number for the student.
7. WHEN a Super_Administrator approves an admission application, THE EHCA-SMS SHALL automatically generate a unique Student_ID for the student.
8. WHEN a Super_Administrator approves an admission application, THE EHCA-SMS SHALL automatically create a Parent Portal Account linked to the student's Parent Email and Parent Phone Number.
9. IF a required admission field is left blank, THEN THE Validator SHALL reject the submission and display a descriptive error identifying the missing field.
10. WHEN an admission is approved, THE EHCA-SMS SHALL assign the student to a class and arm for the active session and term; IF any automated step (Admission_Number generation, Student_ID generation, Parent Portal Account creation, or class assignment) fails, THEN THE EHCA-SMS SHALL roll back the entire approval and display a descriptive error indicating which step failed.

---

### Requirement 6: Student Profile Management

**User Story:** As a Super_Administrator, I want every student to have a comprehensive profile, so that all information about a student is accessible from a single location.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL maintain a student profile containing: Academic Information (Current Class, Current Arm, Session, Term, Subjects Offered), Financial Information (Fee History, Outstanding Balance, Payment History), Attendance Information (Present Days, Absent Days, Attendance Percentage), Academic History (Previous Results, Promotion History), and Discipline Records (Warnings, Suspensions, Commendations).
2. WHEN a student's class or arm changes due to promotion or administrative reassignment, THE EHCA-SMS SHALL update the student's Academic Information and preserve the previous assignment in Academic History.
3. THE EHCA-SMS SHALL calculate and display the Attendance Percentage as the ratio of Present Days to Total School Days for the active term, expressed as a percentage rounded to two decimal places, beginning from the first school day of the term.
4. WHEN a discipline record is added to a student's profile, THE EHCA-SMS SHALL record the type (Warning, Suspension, or Commendation), description, date, and the staff member who created the record.
5. THE EHCA-SMS SHALL allow authorized roles (Super_Administrator, Principal, VP_Administration) to add, view, and update discipline records on a student's profile; Super_Administrators SHALL always be permitted to manage discipline records regardless of any individual permission settings.
6. THE EHCA-SMS SHALL allow authorized roles (Super_Administrator, Principal, VP_Academics, Teacher) to view a student's academic history and results.

---

### Requirement 7: Staff Management

**User Story:** As a Super_Administrator, I want to manage staff records, so that all employee information is stored and accessible within the system.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL maintain a staff record containing: Full Name, Passport Photograph, Staff ID, Qualification, Employment Date, Department, Phone Number, Email Address, and Salary Information.
2. WHEN a Super_Administrator creates a staff record, THE EHCA-SMS SHALL automatically generate a unique Staff ID.
3. THE EHCA-SMS SHALL allow a Super_Administrator to activate or deactivate a staff account.
4. WHEN a staff account is deactivated, THE EHCA-SMS SHALL prevent the staff member from logging into the system while retaining all historical records associated with that staff member.
5. IF a Super_Administrator attempts to create a staff record with an email address already registered in the system, THEN THE Validator SHALL reject the submission entirely and display a descriptive error message requiring a unique email address.
6. THE EHCA-SMS SHALL allow a Super_Administrator to update any field in a staff record, with all changes recorded in the Audit_Log.

---

### Requirement 8: Attendance Management

**User Story:** As a Teacher, I want to record daily student attendance, so that accurate attendance records are maintained for each student.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL allow a Teacher to record attendance for each student in their assigned class-arm on a given school day, with status options: Present, Absent, Late, or Excused.
2. WHEN a Teacher submits attendance for a class-arm on a given day, THE EHCA-SMS SHALL store the attendance record linked to the student, class-arm, date, and active session and term.
3. IF a Teacher attempts to submit attendance for a class-arm on a date for which attendance has already been submitted, THEN THE EHCA-SMS SHALL allow the Teacher to edit the existing record rather than creating a duplicate.
4. THE Report_Engine SHALL generate Daily, Weekly, Monthly, and Term attendance reports for authorized roles (Super_Administrator, Principal, VP_Academics, VP_Administration).
5. WHEN a student is marked Absent, THE Notification_Service SHALL send a notification to the linked Parent within 60 minutes of the attendance submission; IF the notification cannot be delivered within 60 minutes due to technical issues, THE Notification_Service SHALL still send the notification when delivery becomes possible.
6. THE EHCA-SMS SHALL calculate and display each student's attendance percentage for the active term on their student profile.
7. WHILE the active term is open, THE EHCA-SMS SHALL allow Teachers to record attendance only for dates within the term's opening and closing date range.

---

### Requirement 9: Examination and Continuous Assessment Management

**User Story:** As a Teacher, I want to record continuous assessment and examination scores for my students, so that academic performance can be accurately calculated and reported.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL support the following assessment components per subject per student per term: Assignment (maximum 10 marks), Class Test (maximum 10 marks), Project (maximum 10 marks), Mid-Term Test (maximum 10 marks), and Examination (maximum 60 marks), totalling 100 marks.
2. WHEN a Teacher submits scores for a student in a subject, THE EHCA-SMS SHALL automatically calculate the Total Score as the sum of all five assessment components.
3. THE EHCA-SMS SHALL automatically assign a Grade to each Total Score based on the active Grading_System.
4. THE EHCA-SMS SHALL automatically calculate each student's position within their class-arm for each subject, based on Total Score in descending order.
5. THE EHCA-SMS SHALL automatically calculate each student's average score across all subjects for the active term.
6. IF a Teacher enters a score that exceeds the maximum marks for any assessment component, THEN THE Validator SHALL reject the input and display a descriptive error identifying the component and its maximum value; both the rejection and the error display SHALL occur together — the Validator SHALL NOT reject input without displaying an error, nor display an error without rejecting the input.
7. THE VP_Academics SHALL be able to review and approve examination records before Report_Cards are generated.
8. WHEN a Teacher submits scores, THE EHCA-SMS SHALL record the submission timestamp and the Teacher's identity in the Audit_Log.
9. THE EHCA-SMS SHALL allow a Teacher to submit remarks for each student in their class-arm for the active term.

---

### Requirement 10: Grading System Management

**User Story:** As a Super_Administrator, I want to configure the grading system, so that student scores are evaluated according to the school's academic standards.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL apply the following default grade boundaries: A (70–100, Excellent), B (60–69, Very Good), C (50–59, Good), D (45–49, Fair), E (40–44, Pass), F (0–39, Fail).
2. THE Super_Administrator SHALL be able to modify grade boundaries, labels, and remarks for any grade band.
3. WHEN the Grading_System is updated, THE EHCA-SMS SHALL apply the new boundaries to all subsequent score calculations and flag existing term records as requiring recalculation only when the update completes successfully.
4. THE EHCA-SMS SHALL ensure that grade boundaries are contiguous and non-overlapping, covering the full range of 0 to 100.
5. IF a Super_Administrator attempts to configure a Grading_System where boundaries overlap or leave gaps, THEN THE Validator SHALL prevent the invalid configuration in real time, blocking the Super_Administrator from creating conflicts as they are entered, and SHALL display a descriptive error identifying the conflict.

---

### Requirement 11: Report Card Management

**User Story:** As a Principal, I want to approve and issue report cards, so that students and parents receive an official record of academic performance each term.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL generate a Report_Card for each student at the end of each term, containing: School Information (Logo, Name, Address, Contact Details), Student Information (Name, Admission_Number, Class, Arm, Term, Session), Academic Performance (Subject names, CA Scores, Examination Score, Total Score, Grade, Position), Attendance Summary (Total School Days, Days Present, Days Absent), Remarks (Class Teacher Comment, Principal Comment), and Promotion Status (Promoted, Repeated, or Graduated).
2. WHEN the VP_Academics approves examination records, THE EHCA-SMS SHALL make Report_Cards available for Principal review.
3. WHEN the Principal approves a Report_Card, THE EHCA-SMS SHALL mark it as official and make it available for download by the linked Parent.
4. THE EHCA-SMS SHALL allow a Parent to download their child's approved Report_Card as a PDF document.
5. THE EHCA-SMS SHALL display EHCA's school logo, name ("ECWA Hills Christian Academy"), address ("8, Tennessee Crescent, Off Panama Street, Maitama, Abuja"), phone numbers (+234 818 502 3677, +234 806 330 3981), and motto ("Walk in Wisdom") on every generated Report_Card.
6. IF a Report_Card is requested for a student with unapproved examination records, THEN THE EHCA-SMS SHALL immediately prevent all Report_Card generation and processing upon detecting the unapproved records, and display a descriptive error indicating which records require approval.

---

### Requirement 12: Fee Structure Management

**User Story:** As a Super_Administrator, I want to define fee structures per class, so that the correct fees are billed to each student.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL support the following fee types: Tuition Fees, Registration Fees, Examination Fees, Development Levy, ICT Fees, Sports Fees, Library Fees, Uniform Fees, Transport Fees, PTA Fees, and Other Charges.
2. THE Super_Administrator SHALL be able to define a Fee_Structure for each class (JSS1, JSS2, JSS3) per session and term, specifying the amount for each applicable fee type.
3. WHEN a Fee_Structure is defined for a class, THE EHCA-SMS SHALL automatically generate Invoices for all students enrolled in that class for the active session and term.
4. THE EHCA-SMS SHALL allow a Super_Administrator to add custom fee types beyond the default list.
5. IF a Super_Administrator attempts to define a Fee_Structure with a negative amount for any fee type, THEN THE Validator SHALL reject the input and display a descriptive error.
6. WHEN a Fee_Structure is updated after Invoices have been generated, THE EHCA-SMS SHALL recalculate and update the affected Invoices and notify the Bursar.

---

### Requirement 13: Payment and Billing Management

**User Story:** As a Bursar, I want to record and manage student fee payments, so that the school's financial records are accurate and up to date.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL allow a Bursar to record a payment against a student's Invoice, specifying: payment amount, payment date, payment method, and reference number.
2. WHEN a payment is recorded, THE EHCA-SMS SHALL automatically update the student's outstanding balance and generate a Receipt.
3. THE EHCA-SMS SHALL allow a Parent to view their child's Invoices and outstanding balance through the Parent portal.
4. THE EHCA-SMS SHALL allow a Parent to download their child's Invoices and Receipts as PDF documents.
5. THE EHCA-SMS SHALL allow a Bursar to reverse an incorrectly recorded payment, with the reversal reason recorded in the Audit_Log.
6. THE Report_Engine SHALL generate a Daily Collection Report, Monthly Collection Report, and Outstanding Debtors Report for the Bursar and authorized roles.
7. IF a Bursar attempts to record a payment amount of zero or less, THEN THE Validator SHALL reject the input and display a descriptive error; both the rejection and the error display SHALL occur together.
8. WHEN a payment is recorded or reversed, THE EHCA-SMS SHALL record the Bursar's identity, timestamp, and transaction details in the Audit_Log.

---

### Requirement 14: Communication and Notification Management

**User Story:** As a Principal, I want to send announcements and notifications to parents and staff, so that the school community is kept informed of important updates.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL allow the Principal and Super_Administrator to create and publish school-wide announcements visible to all authenticated users.
2. THE Notification_Service SHALL send SMS notifications to Parents for: fee payment reminders, student absence alerts, and examination schedule updates.
3. THE Notification_Service SHALL send email notifications to Parents for: Report_Card availability, payment Receipt confirmation, and school announcements.
4. WHEN an announcement is published, THE EHCA-SMS SHALL record the author, publication timestamp, and content in the Audit_Log.
5. WHERE a Super_Administrator is authenticated, THE EHCA-SMS SHALL allow the Super_Administrator to configure the SMS and email notification settings, including provider credentials, and SHALL deny access to this configuration feature for all other roles or unauthenticated users.
6. IF the Notification_Service fails to deliver a notification, THEN THE EHCA-SMS SHALL log the failure with the recipient, notification type, timestamp, and error details, and retry delivery at least once.

---

### Requirement 15: Promotion and Graduation Management

**User Story:** As a Principal, I want to manage student promotions and graduations, so that students advance to the correct class at the end of each session.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL automatically recommend a promotion decision for each student at the end of a session based on: Academic Performance (Total Score averages), Attendance (Attendance Percentage), and Fee Status (Outstanding Balance).
2. THE EHCA-SMS SHALL support the following promotion outcomes: Promoted (JSS1→JSS2, JSS2→JSS3), Graduated (JSS3 students who complete the programme), and Repeated (student remains in the same class).
3. WHEN the Principal approves a promotion or graduation, THE EHCA-SMS SHALL update the student's class assignment (JSS1→JSS2 or JSS2→JSS3 for promotions), record the promotion in Academic History, and update the student's Report_Card Promotion Status.
4. WHEN a JSS3 student is graduated, THE EHCA-SMS SHALL mark the student's account as Graduated and remove the student from active class lists while retaining all historical records.
5. THE EHCA-SMS SHALL allow the Principal to override the system's promotion recommendation for any individual student, with the override reason recorded in the Audit_Log.
6. IF a student has an outstanding fee balance, THEN THE EHCA-SMS SHALL flag the student's promotion recommendation and require the Principal to explicitly acknowledge the outstanding balance before approving promotion.

---

### Requirement 16: Library Management

**User Story:** As a Super_Administrator, I want to manage the school library, so that book borrowing and returns are tracked accurately.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL maintain a library catalogue containing: Book Title, Author, ISBN, Category, Quantity Available, and Total Quantity.
2. THE EHCA-SMS SHALL automatically create a Library_Card linked to each student's account upon admission approval.
3. THE EHCA-SMS SHALL allow authorized staff to record a book borrowing transaction, linking the book to the student's Library_Card with a borrow date and expected return date.
4. THE EHCA-SMS SHALL allow authorized staff to record a book return, updating the book's available quantity.
5. THE EHCA-SMS SHALL identify overdue books where the return date has passed and the book has not been returned, and display them in an overdue books report.
6. THE EHCA-SMS SHALL allow authorized staff to record a library fine against a student's Library_Card for overdue books.
7. IF a student attempts to borrow a book with zero available quantity, THEN THE EHCA-SMS SHALL prevent the transaction and display a descriptive error; IF the total quantity for a book is negative or otherwise invalid, THEN THE EHCA-SMS SHALL also prevent any borrowing transaction and display a descriptive error.

---

### Requirement 17: Inventory Management

**User Story:** As a Super_Administrator, I want to track school assets and inventory, so that the school's physical resources are accounted for.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL maintain an inventory registry tracking the following asset categories: ICT Equipment (Computers, Printers, Projectors), Furniture (Chairs, Tables, Cabinets), School Assets (Generators, Vehicles), and Sports Equipment.
2. EACH inventory item SHALL record: Item Name, Category, Quantity, Condition, Acquisition Date, and Location.
3. THE EHCA-SMS SHALL allow a Super_Administrator to add, update, and decommission inventory items.
4. WHEN an inventory item is decommissioned, THE EHCA-SMS SHALL retain the item's record with a Decommissioned status and the decommission date.
5. THE Report_Engine SHALL generate an inventory summary report listing all active items by category for authorized roles.

---

### Requirement 18: Transport Management

**User Story:** As a Super_Administrator, I want to manage school transport, so that vehicle routes and student allocations are tracked.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL maintain a transport registry containing: Vehicle Registration Number, Vehicle Type, Driver Name, Driver Phone Number, and Route Information.
2. THE EHCA-SMS SHALL allow a Super_Administrator to allocate a student to a transport route, linking the allocation to the student's profile.
3. THE EHCA-SMS SHALL track Transport Fee payments per student as part of the Fee_Structure and payment records.
4. THE EHCA-SMS SHALL allow a Super_Administrator to update vehicle and driver details at any time.
5. IF a Super_Administrator attempts to allocate a student to a route that does not exist in the transport registry, THEN THE Validator SHALL reject the allocation and display a descriptive error.

---

### Requirement 19: School Dashboard

**User Story:** As a Principal, I want a comprehensive dashboard, so that I can monitor the school's key metrics at a glance.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL display a role-specific Dashboard to each authenticated user upon login.
2. THE Dashboard SHALL display the following metrics for the Principal and Super_Administrator: Total Students, Total Teachers, Total Parents, Total Active Classes, Total Revenue for the active term, Outstanding Fees, Attendance Statistics for the active term, Best Performing Students, Best Performing Classes, Recent Payments, and Recent Admissions.
3. THE EHCA-SMS SHALL update Dashboard metrics in real time or within 5 minutes of the underlying data changing.
4. WHILE a user is viewing the Dashboard, THE EHCA-SMS SHALL display the currently active session and term.
5. THE EHCA-SMS SHALL display a role-appropriate subset of Dashboard metrics for Teachers (class attendance summary, recent score submissions) and Parents (child's attendance, outstanding balance, recent announcements); Principals SHALL see the comprehensive metrics defined in AC2 plus all Teacher and Parent metrics.

---

### Requirement 20: Reports and Analytics

**User Story:** As a Principal, I want to generate comprehensive reports, so that I can make informed decisions about the school's academic and financial performance.

#### Acceptance Criteria

1. THE Report_Engine SHALL generate the following academic reports: Class Performance Report (average scores per subject per class-arm), Subject Performance Report (average scores per subject across all classes), and Student Progress Report (individual student score trends across terms).
2. THE Report_Engine SHALL generate the following financial reports: Revenue Report (total fees collected per term and session), Debtors Report (students with outstanding balances), and Payment Analysis Report (payment methods and collection trends); the Report_Engine SHALL also support generation of additional financial report types beyond these three.
3. THE Report_Engine SHALL generate the following administrative reports: Attendance Report (per student, per class, per term), Enrollment Report (student counts per class-arm per session), Promotion Report (promotion outcomes per session), and Graduation Report (graduated students per session).
4. THE EHCA-SMS SHALL allow authorized users to filter reports by session, term, class, arm, and date range.
5. THE Report_Engine SHALL export all reports in at least PDF and Excel (XLSX) formats.
6. WHEN a report is generated, THE EHCA-SMS SHALL record the generating user, report type, filters applied, and timestamp in the Audit_Log.

---

### Requirement 21: Audit Log and System Configuration

**User Story:** As a Super_Administrator, I want to view audit logs and manage system configurations, so that the system remains secure, traceable, and correctly configured.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL maintain an Audit_Log recording every significant system action, including: user authentication events, role assignments, student record changes, score submissions, payment transactions, report generation, and configuration changes.
2. EACH Audit_Log entry SHALL contain: acting user identity, action type, affected record identifier, before and after values (where applicable), IP address, and timestamp.
3. THE EHCA-SMS SHALL allow a Super_Administrator to search and filter the Audit_Log by user, action type, date range, and affected record.
4. THE EHCA-SMS SHALL allow a Super_Administrator to perform a data backup and restore operation.
5. WHEN a backup is initiated, THE EHCA-SMS SHALL generate a timestamped backup file and record the operation in the Audit_Log.
6. THE EHCA-SMS SHALL allow a Super_Administrator to configure system-wide settings including: school name, logo, address, contact details, active session, active term, notification provider credentials, and grading system.

---

### Requirement 22: Security and Platform Requirements

**User Story:** As a Super_Administrator, I want the platform to be secure and accessible across devices, so that user data is protected and the system is usable by all stakeholders.

#### Acceptance Criteria

1. THE EHCA-SMS SHALL authenticate all users with a username and password before granting access to any feature.
2. THE EHCA-SMS SHALL enforce password complexity requirements: minimum 8 characters, at least one uppercase letter, one lowercase letter, one digit, and one special character; IF a password does not meet these requirements, THE EHCA-SMS SHALL reject it immediately at the point of creation or change.
3. WHEN a user fails authentication 5 consecutive times, THE EHCA-SMS SHALL lock the account immediately upon the 5th failed attempt and notify the Super_Administrator.
4. THE EHCA-SMS SHALL transmit all data over HTTPS using TLS 1.2 or higher.
5. THE EHCA-SMS SHALL be responsive and fully functional on desktop computers, tablets, and mobile phones with screen widths from 320px to 2560px.
6. THE EHCA-SMS SHALL be built on Laravel 12, PHP 8.2, MySQL, Blade Templates, Tailwind CSS, JavaScript, and AJAX.
7. IF a session token expires, THEN THE EHCA-SMS SHALL redirect the user to the login page and display a session expiry message.
8. THE EHCA-SMS SHALL sanitize all user inputs to prevent SQL injection, cross-site scripting (XSS), and cross-site request forgery (CSRF) attacks.
