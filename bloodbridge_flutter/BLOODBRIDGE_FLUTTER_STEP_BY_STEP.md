# BloodBridge Flutter Mobile App - Complete Step-by-Step Implementation Guide

This guide is written in strict sequence so you can follow it task-by-task and build your app without confusion.

## 1) Goal

Build a complete Flutter mobile app named **BloodBridge** that connects to your existing PHP backend in:

- `c:/xampp/htdocs/blood_bank/apis`

The app includes reusable header/footer layout, API integration, and 12 separate screens.

## 2) What is already created for you

The project now includes this modular Flutter structure:

```text
lib/
  main.dart
  core/
    constants/
      app_constants.dart
      api_endpoints.dart
    theme/
      app_theme.dart
  routes/
    app_routes.dart
  models/
    donor.dart
  services/
    api_client.dart
    auth_service.dart
    donor_service.dart
    request_service.dart
  widgets/
    app_shell.dart
  screens/
    auth/
      splash_screen.dart
      login_screen.dart
      register_screen.dart
    home/
      dashboard_screen.dart
      contact_support_screen.dart
    donor/
      search_donors_screen.dart
      donation_history_screen.dart
    request/
      request_blood_screen.dart
      my_requests_screen.dart
    camp/
      camp_list_screen.dart
    profile/
      profile_screen.dart
    settings/
      settings_screen.dart
```

## 3) Screen list (12 screens)

1. Splash
2. Login
3. Register
4. Dashboard
5. Search Donors
6. Request Blood
7. My Requests
8. Donation History
9. Camp List
10. Profile
11. Settings
12. Contact Support

## 4) Header and footer design approach

To keep every screen consistent:

- **Header**: implemented with `AppBar` in `widgets/app_shell.dart`
- **Footer**: implemented with `BottomNavigationBar` in `widgets/app_shell.dart`

This means all major screens use one reusable layout wrapper (`AppShell`) and your UI remains consistent.

## 5) Backend linking details

### Current endpoint mapping

In `lib/core/constants/api_endpoints.dart`, these endpoints are configured:

- `login.php`
- `register.php`
- `search_donors.php`
- `patient_request_blood.php`

### Important networking note

- Android emulator cannot access `localhost` directly.
- Use `http://10.0.2.2/...` for Android emulator.
- For physical phone, replace base URL with your PC IP, for example:
  - `http://192.168.1.10/blood_bank/apis`

## 6) API response format expectation

For stable app behavior, PHP APIs should return JSON consistently.

Recommended format:

```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "id": "1",
    "name": "Ali"
  }
}
```

For list endpoints:

```json
{
  "success": true,
  "data": [
    {
      "name": "Ali",
      "blood_group": "A+",
      "city": "Lahore",
      "contact": "03001234567"
    }
  ]
}
```

## 7) How data flows in app

1. Screen collects form input.
2. Screen calls service class.
3. Service class calls `ApiClient`.
4. `ApiClient` sends HTTP request and parses JSON.
5. Screen shows success/failure message and updates UI.

## 8) Exact execution steps (copy and perform)

### Step 1: Open terminal in Flutter folder

```powershell
cd c:\xampp\htdocs\blood_bank\bloodbridge_flutter
```

### Step 2: Install dependencies

```powershell
flutter pub get
```

### Step 3: Verify device list

```powershell
flutter devices
```

### Step 4: Run app

```powershell
flutter run
```

### Step 5: If app does not connect to backend

Do these checks in order:

1. Apache and MySQL are running in XAMPP.
2. Open endpoint in browser/Postman and confirm JSON response.
3. Confirm base URL in `api_endpoints.dart`.
4. If physical device is used, use local IP instead of `10.0.2.2`.
5. Ensure phone and computer are on same network.

## 9) Where to edit when you want changes

- App name/tagline: `core/constants/app_constants.dart`
- API URLs: `core/constants/api_endpoints.dart`
- Theme/colors: `core/theme/app_theme.dart`
- Navigation routes: `routes/app_routes.dart`
- Header/footer shared layout: `widgets/app_shell.dart`
- Login logic: `services/auth_service.dart` + `screens/auth/login_screen.dart`
- Register logic: `services/auth_service.dart` + `screens/auth/register_screen.dart`
- Donor search logic: `services/donor_service.dart` + `screens/donor/search_donors_screen.dart`
- Blood request logic: `services/request_service.dart` + `screens/request/request_blood_screen.dart`

## 10) Suggested next improvements (in sequence)

1. Add local storage for login session (SharedPreferences).
2. Add token-based auth if backend supports JWT.
3. Replace demo hardcoded lists with real API calls for all screens.
4. Add loading, empty, and error states uniformly.
5. Add form field validation with regex for email/phone.
6. Add role-based navigation (Donor / Hospital / Admin).
7. Add pagination for donor and request lists.
8. Add pull-to-refresh on list screens.
9. Add unit/widget tests.
10. Prepare release build configs.

## 11) Mapping to your existing PHP pages/apis

Your Flutter app is currently integrated with API endpoints in `apis/`.

If you also want to integrate pages under `pages/` (for admin/hospital workflows), create additional API wrappers in `apis/` first, then add corresponding Flutter services and screens.

Recommended order:

1. Create backend API endpoint.
2. Test with Postman.
3. Add endpoint constant in Flutter.
4. Add service method.
5. Add screen UI + submit/view flow.
6. Add route and navigation.

## 12) Troubleshooting checklist

- HTTP 404: wrong endpoint URL or file name mismatch.
- HTTP 500: server-side PHP error. Check Apache/PHP logs.
- JSON parse error: endpoint returned HTML or warning text instead of JSON.
- CORS issue: mostly relevant for Web, not Android/iOS app.
- Empty donor list: confirm backend returns key `data` or `donors`.

## 13) Final verification checklist

- App launches to splash then login.
- Register screen submits successfully.
- Login navigates to dashboard.
- Bottom footer navigation works.
- Search donors calls backend and renders list.
- Request blood sends form data to backend.
- Profile/settings/support screens open correctly.

If all checks pass, your baseline BloodBridge mobile project is ready for feature expansion.
