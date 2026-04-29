import 'package:flutter/material.dart';

import '../../routes/app_routes.dart';
import '../../widgets/app_shell.dart';

class DashboardScreen extends StatelessWidget {
  const DashboardScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return AppShell(
      title: 'Dashboard',
      selectedIndex: 0,
      body: ListView(
        children: [
          const _StatCard(title: 'Available Donors', value: '248'),
          const _StatCard(title: 'Active Requests', value: '19'),
          const _StatCard(title: 'Nearby Camps', value: '6'),
          const SizedBox(height: 8),
          ElevatedButton.icon(
            onPressed: () =>
                Navigator.pushNamed(context, AppRoutes.searchDonors),
            icon: const Icon(Icons.search),
            label: const Text('Search Donors'),
          ),
          const SizedBox(height: 8),
          ElevatedButton.icon(
            onPressed: () =>
                Navigator.pushNamed(context, AppRoutes.requestBlood),
            icon: const Icon(Icons.bloodtype),
            label: const Text('Request Blood'),
          ),
        ],
      ),
    );
  }
}

class _StatCard extends StatelessWidget {
  final String title;
  final String value;

  const _StatCard({required this.title, required this.value});

  @override
  Widget build(BuildContext context) {
    return Card(
      child: ListTile(
        title: Text(title),
        trailing: Text(value, style: Theme.of(context).textTheme.titleLarge),
      ),
    );
  }
}
