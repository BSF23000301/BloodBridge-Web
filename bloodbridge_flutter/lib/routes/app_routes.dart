import 'package:flutter/material.dart';

import '../screens/auth/login_screen.dart';
import '../screens/auth/register_screen.dart';
import '../screens/auth/splash_screen.dart';
import '../screens/camp/camp_list_screen.dart';
import '../screens/donor/donation_history_screen.dart';
import '../screens/donor/search_donors_screen.dart';
import '../screens/home/contact_support_screen.dart';
import '../screens/home/dashboard_screen.dart';
import '../screens/profile/profile_screen.dart';
import '../screens/request/my_requests_screen.dart';
import '../screens/request/request_blood_screen.dart';
import '../screens/settings/settings_screen.dart';

class AppRoutes {
  static const String splash = '/';
  static const String login = '/login';
  static const String register = '/register';
  static const String dashboard = '/dashboard';
  static const String searchDonors = '/search-donors';
  static const String requestBlood = '/request-blood';
  static const String myRequests = '/my-requests';
  static const String donationHistory = '/donation-history';
  static const String campList = '/camp-list';
  static const String profile = '/profile';
  static const String settings = '/settings';
  static const String contactSupport = '/contact-support';

  static Map<String, WidgetBuilder> get routes {
    return {
      splash: (_) => const SplashScreen(),
      login: (_) => const LoginScreen(),
      register: (_) => const RegisterScreen(),
      dashboard: (_) => const DashboardScreen(),
      searchDonors: (_) => const SearchDonorsScreen(),
      requestBlood: (_) => const RequestBloodScreen(),
      myRequests: (_) => const MyRequestsScreen(),
      donationHistory: (_) => const DonationHistoryScreen(),
      campList: (_) => const CampListScreen(),
      profile: (_) => const ProfileScreen(),
      settings: (_) => const SettingsScreen(),
      contactSupport: (_) => const ContactSupportScreen(),
    };
  }
}
