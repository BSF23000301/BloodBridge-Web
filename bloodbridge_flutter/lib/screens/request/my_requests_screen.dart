import 'package:flutter/material.dart';

import '../../widgets/app_shell.dart';

class MyRequestsScreen extends StatelessWidget {
  const MyRequestsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final requests = [
      {'patient': 'Sara Khan', 'blood': 'B+', 'status': 'Pending'},
      {'patient': 'Ahmed Raza', 'blood': 'O-', 'status': 'Approved'},
    ];

    return AppShell(
      title: 'My Requests',
      selectedIndex: 2,
      body: ListView.builder(
        itemCount: requests.length,
        itemBuilder: (context, index) {
          final item = requests[index];
          return Card(
            child: ListTile(
              title: Text('${item['patient']} (${item['blood']})'),
              subtitle: Text('Status: ${item['status']}'),
            ),
          );
        },
      ),
    );
  }
}
