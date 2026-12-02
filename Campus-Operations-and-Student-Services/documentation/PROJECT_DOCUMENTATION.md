# CAMPUS OPERATIONS AND STUDENT SERVICES SYSTEM
## Project Documentation

### 1. Project Overview
The Campus Operations and Student Services System is a web-based platform intended to centralize selected campus support activities. It provides a common portal where campus users can submit student service requests and report facility or maintenance concerns. Authorized personnel can view user accounts and monitor operational information.

### 2. Problem Statement
Campus support requests may be received through different offices and communication channels, making it difficult for students and staff to track progress. Facility concerns may also be reported informally, resulting in incomplete records. A centralized system can improve request documentation, visibility, and coordination.

### 3. General Objective
To design and develop a web-based system that supports campus operations and student services through centralized request submission, tracking, and basic account management.

### 4. Specific Objectives
- Provide authenticated access to the system.
- Allow users to submit and track student service requests.
- Allow users to report facility and maintenance concerns.
- Display dashboard summaries of users, students, and open requests.
- Provide authorized staff with a basic user directory.
- Store records in a relational MySQL database.

### 5. Scope and Limitations
**Included:** login/logout, dashboard, student service requests, facility issue reports, user listing for authorized roles, and database schema for students, faculty, courses, enrollments, announcements, notifications, and reports.

**Limitations:** this starter version does not yet implement full enrollment processing, course scheduling, online payments, document issuance workflows, SMS/email notifications, advanced analytics, or complete administrative CRUD. These can be added in later development phases. The sample data and demo account are for local testing only.

### 6. Target Users and Roles
- **Administrator:** oversees the system and may view the user directory.
- **Registrar Staff:** can view the user directory and support student-related services.
- **Faculty Member:** intended for faculty-facing functions in future modules.
- **Student:** can submit and track personal service and facility requests.

### 7. Technology Stack
| Layer | Technology | Purpose |
|---|---|---|
| Front end | HTML5, CSS3 | Page structure and responsive design |
| Client scripting | JavaScript | Basic interaction |
| Back end | PHP 8+ | Authentication and application processing |
| Database | MySQL | Persistent data storage |
| Local server | XAMPP / Apache | Local development and testing |
| Code hosting | GitHub | Version control and project collaboration |

### 8. System Architecture
The application follows a basic client-server architecture. A browser sends HTTP requests to the Apache web server. PHP validates requests and communicates with MySQL through PDO prepared statements. The server returns HTML pages to the browser.

### 9. Main Modules
1. Authentication – validates user credentials and manages sessions.
2. Dashboard – summarizes users, student records, and open requests.
3. Student Services – accepts categorized service requests and displays the signed-in user's requests.
4. Campus Operations – accepts facility reports with priority and displays the user's reports.
5. User Management – displays campus accounts to Administrator and Registrar Staff roles.

### 10. Database Design
The database is named `campus_operations`. Main tables include:
- `users`: account details, roles, and status.
- `students`: student number, program, and year level linked to a user.
- `faculty`: employee number and department linked to a user.
- `courses`: course code, title, units, and department.
- `enrollments`: student-course registration by academic year and semester.
- `service_requests`: student and campus service requests.
- `campus_facilities`: facility directory and availability.
- `maintenance_requests`: facility issue reports and status.
- `announcements`: campus notices.
- `notifications`: user-specific notifications.
- `reports`: generated report metadata.

### 11. Security Considerations
The application uses password hashing verification, PDO prepared statements, HTML output escaping, session authentication, role checks for the user directory, and CSRF tokens on POST forms. For deployment, use HTTPS, unique strong passwords, least-privilege database credentials, regular backups, login rate limiting, audit logging, and security testing.

### 12. Installation and Testing
Follow the XAMPP instructions in the root `README.md`. Test the login using the demo account, open the dashboard, submit a service request, submit a facility report, verify that the records appear in the respective lists, and confirm that a non-administrator/non-registrar role cannot access user management.

### 13. Future Enhancements
- Admin interface to update request statuses.
- Complete student and faculty profile management.
- Enrollment and course management workflows.
- Announcement publishing and notifications.
- Search, filtering, printable reports, and audit trail.
- Email notifications and secure document request processing.

### 14. Conclusion
The project provides a foundational campus portal that demonstrates authentication, role-aware access, request processing, database integration, and responsive user interface design. It can be expanded to cover additional campus workflows as requirements are finalized.
