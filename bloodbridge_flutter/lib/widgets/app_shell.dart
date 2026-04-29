import 'package:flutter/material.dart';

import '../routes/app_routes.dart';

class AppShell extends StatelessWidget {
  final String title;
  final Widget body;
  final int selectedIndex;
  final List<Widget>? actions;

  const AppShell({
    super.key,
    required this.title,
    required this.body,
    this.selectedIndex = 0,
    this.actions,
  });

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text(title), actions: actions),
      body: SafeArea(
        child: Padding(padding: const EdgeInsets.all(16), child: body),
      ),
      bottomNavigationBar: BottomNavigationBar(
        currentIndex: selectedIndex,
        onTap: (index) => _handleBottomNavTap(context, index),
        type: BottomNavigationBarType.fixed,
        items: const [
          BottomNavigationBarItem(icon: Icon(Icons.home), label: 'Home'),
          BottomNavigationBarItem(icon: Icon(Icons.search), label: 'Donors'),
          BottomNavigationBarItem(
            icon: Icon(Icons.bloodtype),
            label: 'Request',
          ),
          BottomNavigationBarItem(icon: Icon(Icons.person), label: 'Profile'),
        ],
      ),
    );
  }

  void _handleBottomNavTap(BuildContext context, int index) {
    final String targetRoute;

    switch (index) {
      case 0:
        targetRoute = AppRoutes.dashboard;
        break;
      case 1:
        targetRoute = AppRoutes.searchDonors;
        break;
      case 2:
        targetRoute = AppRoutes.requestBlood;
        break;
      case 3:
        targetRoute = AppRoutes.profile;
        break;
      default:
        return;
    }

    if (ModalRoute.of(context)?.settings.name == targetRoute) {
      return;
    }

    Navigator.pushNamed(context, targetRoute);
  }
}
