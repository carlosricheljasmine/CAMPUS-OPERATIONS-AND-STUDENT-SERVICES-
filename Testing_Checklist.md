# Testing Checklist

Mark each item after testing. Use fictional data.

## Login and access
- [ ] Student can open the Student registration tab.
- [ ] Student can create an account with complete valid details.
- [ ] New public registrations are assigned the Student role.
- [ ] Duplicate usernames are rejected.
- [ ] Passwords under 8 characters are rejected.
- [ ] Password confirmation mismatch is rejected.
- [ ] Correct admin credentials allow login.
- [ ] Incorrect password is rejected.
- [ ] Inactive account cannot log in.
- [ ] Logout returns to the login screen.
- [ ] Student cannot see User Management.
- [ ] Staff can access service/operations management.

## Student Services
- [ ] Student can submit a service request.
- [ ] Empty request details are rejected.
- [ ] Student sees only their own requests.
- [ ] Staff/Admin can update request status.
- [ ] Updated status persists after refresh.

## Campus Operations
- [ ] User can submit a campus report with location and description.
- [ ] Missing required fields are rejected.
- [ ] Student sees only their own reports.
- [ ] Staff/Admin can view all reports and update status.

## Announcements
- [ ] Admin/Staff can publish an announcement.
- [ ] Announcement title/body are required.
- [ ] Published announcement appears in the feed.
- [ ] Audience filtering behaves as expected.

## User Management
- [ ] Admin can create a user.
- [ ] Duplicate username is rejected.
- [ ] Password shorter than 8 characters is rejected.
- [ ] Admin can activate/deactivate accounts.
- [ ] Current admin cannot deactivate their own account.

## Database and usability
- [ ] Database is created automatically.
- [ ] Records remain after app restart.
- [ ] Dashboard counters update after new records.
- [ ] Layout is usable on desktop and mobile width.
- [ ] No real student data or passwords are committed to GitHub.
