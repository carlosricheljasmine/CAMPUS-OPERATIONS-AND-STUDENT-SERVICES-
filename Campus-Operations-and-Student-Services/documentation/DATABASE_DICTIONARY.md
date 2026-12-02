# Database Data Dictionary

| Table | Important fields | Description |
|---|---|---|
| users | id, full_name, email, password_hash, role, status | Login accounts and access roles |
| students | id, user_id, student_number, program, year_level | Student profile information |
| faculty | id, user_id, employee_number, department | Faculty profile information |
| courses | id, course_code, course_title, units | Course catalog |
| enrollments | id, student_id, course_id, school_year, semester, status | Student course registration |
| service_requests | id, user_id, request_type, details, status | Student service submissions |
| campus_facilities | id, facility_name, building, status | Campus facility directory |
| maintenance_requests | id, user_id, facility, issue, priority, status | Facility issue reports |
| announcements | id, title, body, posted_by, status | Campus announcements |
| notifications | id, user_id, title, message, is_read | User notifications |
| reports | id, report_name, generated_by, generated_at | Generated report metadata |

Primary keys are auto-incrementing integer `id` fields. Foreign keys connect profile and activity records to users, students, courses, or the staff member who generated a record.
