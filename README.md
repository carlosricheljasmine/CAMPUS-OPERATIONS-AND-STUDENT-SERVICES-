# Campus Operations and Student Services

A Streamlit + SQLite demo portal for student service requests, campus issue reporting, announcements, and account administration.

## Features
- Login with role-based navigation (Admin, Staff, Student)
- Open student self-registration (new accounts are assigned the Student role)
- Dashboard summary and latest announcements
- Student service request submission and staff status updates
- Campus facility/operations reports and status tracking
- Announcements posting (Admin/Staff)
- User creation and activation/deactivation (Admin)
- SQLite database auto-created at first launch with sample announcements and a demo admin account

## Run locally
1. Install Python 3.10 or newer.
2. Open a terminal in this project folder.
3. Create and activate a virtual environment (recommended):
   - Windows: `py -m venv .venv` then `.venv\\Scripts\\activate`
   - macOS/Linux: `python3 -m venv .venv` then `source .venv/bin/activate`
4. Install dependencies: `pip install -r requirements.txt`
5. Start: `streamlit run app.py`

## Demo login
- Username: `admin`
- Password: `Admin123!`

Change this demo password and use non-sensitive sample data before presenting. This is a classroom prototype, not a production-ready campus system.

## GitHub guide
1. Create a new GitHub repository.
2. Upload `app.py`, `requirements.txt`, `README.md`, `.gitignore`, and the documentation folder.
3. Do not upload real student information, credentials, or a live database. The `.gitignore` excludes database files by default; remove the database file from the staged commit if it was created locally.
4. For Streamlit Community Cloud, connect the repository, choose `app.py` as the main file, and deploy.
5. If deployed publicly, replace demo credentials and add proper secrets/hosting controls before sharing.

## Database
SQLite database file: `campus_ops.db`. It is initialized automatically on first run. Tables: `users`, `service_requests`, `campus_issues`, and `announcements`.

## Important limitations
This is a student project prototype. It uses local SQLite storage and basic role-based access. Before real deployment, add password reset, audit logs, CSRF/session hardening, backups, stronger authorization review, privacy notices, and a managed database.


## Student registration
Students can create their own accounts from the **Student registration** tab on the login page. New public registrations are always assigned the `Student` role. Admin and Staff accounts can only be created by an administrator.
