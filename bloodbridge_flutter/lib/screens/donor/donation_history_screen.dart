import 'package:flutter/material.dart';

import '../../widgets/app_shell.dart';

class DonationHistoryScreen extends StatelessWidget {
  const DonationHistoryScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final donations = [
      {'date': '2026-02-13', 'location': 'City Blood Bank', 'units': '1'},
      {'date': '2025-10-03', 'location': 'Community Camp', 'units': '1'},
    ];

    return AppShell(
      title: 'Donation History',
      selectedIndex: 1,
      body: ListView.builder(
        itemCount: donations.length,
        itemBuilder: (context, index) {
          final item = donations[index];
          return Card(
            child: ListTile(
              leading: const Icon(Icons.volunteer_activism),
              title: Text(item['location'] ?? ''),
              subtitle: Text(item['date'] ?? ''),
              trailing: Text('${item['units']} unit'),
            ),
          );
        },
      ),
    );
  }
}
