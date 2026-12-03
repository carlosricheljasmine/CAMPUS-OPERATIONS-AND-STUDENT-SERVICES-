# Project Documentation
## Project Title
Campus Operations and Student Services System

## 1. Project Overview
The Campus Operations and Student Services System is a web-based portal designed to centralize common student support requests, campus facility reports, announcements, and basic user account administration. It aims to make campus communication more organized and provide a simple way to track requests.

## 2. Objectives
- Provide a single portal for student service requests.
- Allow campus users to report facility, cleanliness, safety, and equipment concerns.
- Enable staff to monitor and update request/report statuses.
- Publish campus announcements in one place.
- Provide administrator controls for demo user accounts.

## 3. Scope
### Included
Login, student self-registration, role-based navigation, dashboard counters, service request creation and tracking, campus issue reporting, announcements, account management, and SQLite persistence.
### Not included
Integration with official student records, payment systems, SMS/email notifications, single sign-on, or production-grade identity verification.

## 4. User Roles
- **Admin:** manage accounts; view and update requests/reports; publish announcements.
- **Staff:** view and update service requests/reports; publish announcements.
- **Student:** can self-register, submit and view own requests/reports, and read announcements. Public registration always creates a Student account.

## 5. Technology
- Python
- Streamlit UI
- SQLite database
- PBKDF2-HMAC-SHA256 password hashing

## 6. Database Design
- `users`: username, password hash, name, role, email, active status, created date.
- `service_requests`: requester, service type, details, status, submitted date.
- `campus_issues`: reporter, location, category, description, priority, status, reported date.
- `announcements`: title, body, audience, poster, posted date.

## 7. Basic Workflow
1. User signs in.
2. Dashboard displays summary counters and recent announcements/requests.
3. Student submits a service request or campus report.
4. Staff/Admin reviews and updates status.
5. Admin manages user accounts and authorized staff posts announcements.

## 8. Security and Privacy Notes
The project is a classroom prototype. Use fictional sample data only. Do not store sensitive personal or official student information in a public demo. Replace the seeded demo password before sharing. Production use requires security review, secure hosting, backups, privacy controls, and stronger authentication/session management.

## 9. Future Enhancements
Email notifications, downloadable reports, request search/filtering, password reset, audit trail, department routing, and official identity integration.
