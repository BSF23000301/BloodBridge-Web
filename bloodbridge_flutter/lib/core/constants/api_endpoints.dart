import 'package:flutter/foundation.dart';

class ApiEndpoints {
  static const String _overrideBaseUrl = String.fromEnvironment('API_BASE_URL');

  static String get baseUrl {
    if (_overrideBaseUrl.isNotEmpty) {
      return _overrideBaseUrl;
    }

    if (kIsWeb) {
      return 'http://localhost/blood_bank/apis';
    }

    switch (defaultTargetPlatform) {
      case TargetPlatform.android:
        return 'http://10.0.2.2/blood_bank/apis';
      case TargetPlatform.iOS:
      case TargetPlatform.windows:
      case TargetPlatform.macOS:
      case TargetPlatform.linux:
      case TargetPlatform.fuchsia:
        return 'http://localhost/blood_bank/apis';
    }
  }

  static String get login => '$baseUrl/login.php';
  static String get register => '$baseUrl/register.php';
  static String get searchDonors => '$baseUrl/search_donors.php';
  static String get patientRequestBlood => '$baseUrl/patient_request_blood.php';
}
