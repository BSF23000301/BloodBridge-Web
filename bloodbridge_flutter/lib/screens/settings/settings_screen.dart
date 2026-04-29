import 'package:flutter/material.dart';

import '../../routes/app_routes.dart';
import '../../widgets/app_shell.dart';

class SettingsScreen extends StatelessWidget {
  const SettingsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return AppShell(
      title: 'Settings',
      selectedIndex: 3,
      body: ListView(
        children: [
          SwitchListTile(
            value: true,
            onChanged: (_) {},
            title: const Text('Push Notifications'),
          ),
          ListTile(
            leading: const Icon(Icons.support_agent),
            title: const Text('Contact Support'),
            onTap: () => Navigator.pushNamed(context, AppRoutes.contactSupport),
          ),
          ListTile(
            leading: const Icon(Icons.history),
            title: const Text('Donation History'),
            onTap: () =>
                Navigator.pushNamed(context, AppRoutes.donationHistory),
          ),
          ListTile(
            leading: const Icon(Icons.logout),
            title: const Text('Logout'),
            onTap: () => Navigator.pushNamedAndRemoveUntil(
              context,
              AppRoutes.login,
              (route) => false,
            ),
          ),
        ],
      ),
    );
  }
}
