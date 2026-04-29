import 'package:flutter/material.dart';

import '../../widgets/app_shell.dart';

class ContactSupportScreen extends StatelessWidget {
  const ContactSupportScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return AppShell(
      title: 'Contact Support',
      selectedIndex: 0,
      body: ListView(
        children: const [
          Card(
            child: ListTile(
              leading: Icon(Icons.email),
              title: Text('Email'),
              subtitle: Text('support@bloodbridge.app'),
            ),
          ),
          Card(
            child: ListTile(
              leading: Icon(Icons.phone),
              title: Text('Phone'),
              subtitle: Text('+92 42 0000 0000'),
            ),
          ),
          Card(
            child: ListTile(
              leading: Icon(Icons.schedule),
              title: Text('Working Hours'),
              subtitle: Text('Monday to Saturday, 9:00 AM to 6:00 PM'),
            ),
          ),
        ],
      ),
    );
  }
}
