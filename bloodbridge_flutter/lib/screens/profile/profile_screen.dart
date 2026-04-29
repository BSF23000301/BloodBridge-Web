import 'package:flutter/material.dart';

import '../../routes/app_routes.dart';
import '../../widgets/app_shell.dart';

class ProfileScreen extends StatelessWidget {
  const ProfileScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return AppShell(
      title: 'Profile',
      selectedIndex: 3,
      actions: [
        IconButton(
          onPressed: () => Navigator.pushNamed(context, AppRoutes.settings),
          icon: const Icon(Icons.settings),
        ),
      ],
      body: ListView(
        children: [
          const CircleAvatar(radius: 40, child: Icon(Icons.person, size: 40)),
          const SizedBox(height: 12),
          Center(
            child: Text(
              'Muhammad Ali',
              style: Theme.of(context).textTheme.titleLarge,
            ),
          ),
          const SizedBox(height: 4),
          const Center(child: Text('A+ Donor')),
          const SizedBox(height: 20),
          Card(
            child: ListTile(
              leading: const Icon(Icons.phone),
              title: const Text('Contact'),
              subtitle: const Text('+92 300 0000000'),
            ),
          ),
          Card(
            child: ListTile(
              leading: const Icon(Icons.location_city),
              title: const Text('City'),
              subtitle: const Text('Lahore'),
            ),
          ),
        ],
      ),
    );
  }
}
