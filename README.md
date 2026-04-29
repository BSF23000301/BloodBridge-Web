# BloodBridge - Semester Web Application Project

A complete blood bank management web application built with basic technologies:
- Frontend: HTML, CSS, Bootstrap, JavaScript
- Backend: PHP (procedural + mysqli prepared statements)
- Database: MySQL
- Local server: XAMPP (Apache + MySQL)

This project now includes secure authentication, role-based access (Admin, Donor, Hospital, Patient), CRUD flows, search/filter features, responsive dashboards, and improved security handling.

## 1) Features

### User Management
- User registration with role selection: Donor, Hospital, Patient
- Login with role-based dashboard routing
- Profile update pages for roles
- Forgot/reset password flow with OTP fields and expiry
- Session-based authentication

### Data Handling (CRUD)
Main entities covered:
- `users`
- `donors`
- `hospitals`
- `blood_requests`
- `blood_camps`
- `blood_inventory`

CRUD examples:
- Create: donor, hospital, blood request, camp
- Read: donor list, hospital list, request history, inventory
- Update: donor/hospital/camp edits, request status updates
- Delete: donor/hospital delete actions

### Interactive Interface
- Responsive pages using Bootstrap
- Role-specific dashboards:
  - `pages/admin_dashboard.php`
  - `pages/donor_dashboard.php`
  - `pages/hospital_dashboard.php`
  - `pages/patient_dashboard.php`
- Dynamic tables, filters, and status badges

### Optional Advanced Features Included
- Search/filter pages (`search_*` and request management screens)
- Role-based access control (RBAC)
- OTP reset flow
- Google login flow (configurable via environment values)

## 2) Security Improvements Implemented

### SQL Injection Protection
- Replaced vulnerable raw SQL usage in critical pages/APIs with prepared statements.

### XSS Mitigation
- Output escaping via `htmlspecialchars` in display templates.

### CSRF Protection
- Added token generation/verification for sensitive form actions and destructive links.
- Shared helper: `includes/auth.php`

### Authentication and Session Handling
- Shared role checks and login checks via helper:
  - `require_login()`
  - `require_role()`
- Session ID regeneration on login.
- Token helper for API endpoints:
  - `apis/helpers/auth.php`

## 3) Important Files Added/Updated

### New
- `includes/auth.php` (session role + CSRF utilities)
- `apis/helpers/auth.php` (API token generation/verification)
- `pages/patient_dashboard.php` (new patient role dashboard)

### Key Updated (security + role integration)
- `apis/login.php`
- `apis/post_requests.php`
- `apis/patient_request_blood.php`
- `pages/login.php`
- `pages/login_auth.php`
- `pages/signup.php`
- `pages/request_blood.php`
- `pages/request_blood_form.php`
- `pages/manage_requests.php`
- `pages/update_request.php`
- `pages/add_hospital.php`
- `pages/add_donor.php`
- `pages/edit_hospital.php`
- `pages/edit_donor.php`
- `pages/edit_camp.php`
- `pages/delete_hospital.php`
- `pages/delete_donors.php`
- `pages/manage_hospitals.php`
- `pages/view_donors.php`
- `pages/pending_requests.php`
- `pages/google_auth.php`
- `pages/forgot_password.php`
- `pages/reset_password.php`
- `pages/hospital_dashboard.php`
- `pages/hospital_profile.php`
- `pages/my_requests.php`
- `pages/my_donor_card.php`
- `includes/header.php`
- `includes/donor_header.php`
- `includes/hospital_header.php`

## 4) Setup Instructions (Local)

1. Place project in XAMPP htdocs:
- `c:/xampp/htdocs/blood_bank`

2. Start services:
- Apache
- MySQL

3. Create database in phpMyAdmin:
- Name: `bloodcare_db`

4. Import your SQL schema/data.

5. Confirm DB config:
- `includes/db_connection.php`

6. Open app:
- `http://localhost/blood_bank/pages/index.php`

## 5) Google Login Configuration

Do not hardcode secrets in production.
Set environment values for:
- `GOOGLE_CLIENT_ID`
- `GOOGLE_CLIENT_SECRET`
- `GOOGLE_REDIRECT_URI`

Used by:
- `pages/google_auth.php`

## 6) Deployment (Free Hosting)

You can deploy on any free PHP hosting provider (InfinityFree, 000webhost, etc.):

1. Push source code to public GitHub repository.
2. Export MySQL database and import it on hosting panel.
3. Upload project files via file manager/FTP.
4. Update DB credentials in `includes/db_connection.php`.
5. Configure domain/subdomain and test role-based login + CRUD flows.

## 7) Notes for Evaluation

This project satisfies semester requirements for:
- Technology flexibility
- User management
- CRUD + validation + database integration
- Interactive and responsive UI
- Optional advanced features (search/filter, RBAC)
- Security controls (SQLi, XSS output escaping, CSRF, session handling)
- Deployment readiness and documentation

