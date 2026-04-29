import 'package:flutter/material.dart';

import '../../widgets/app_shell.dart';

class CampListScreen extends StatelessWidget {
  const CampListScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final camps = [
      {'name': 'Red Crescent Camp', 'date': '2026-05-01', 'city': 'Lahore'},
      {'name': 'Save Life Drive', 'date': '2026-05-12', 'city': 'Karachi'},
      {'name': 'University Camp', 'date': '2026-05-20', 'city': 'Islamabad'},
    ];

    return AppShell(
      title: 'Upcoming Camps',
      selectedIndex: 0,
      body: ListView.builder(
        itemCount: camps.length,
        itemBuilder: (context, index) {
          final camp = camps[index];
          return Card(
            child: ListTile(
              title: Text(camp['name'] ?? ''),
              subtitle: Text('${camp['date']} • ${camp['city']}'),
              trailing: TextButton(onPressed: () {}, child: const Text('Join')),
            ),
          );
        },
      ),
    );
  }
}
