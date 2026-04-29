import 'package:flutter/material.dart';

import '../../models/donor.dart';
import '../../services/donor_service.dart';
import '../../widgets/app_shell.dart';

class SearchDonorsScreen extends StatefulWidget {
  const SearchDonorsScreen({super.key});

  @override
  State<SearchDonorsScreen> createState() => _SearchDonorsScreenState();
}

class _SearchDonorsScreenState extends State<SearchDonorsScreen> {
  final TextEditingController _bloodGroupController = TextEditingController();
  final TextEditingController _cityController = TextEditingController();
  final DonorService _donorService = DonorService();

  List<Donor> _donors = const [];
  bool _isLoading = false;

  @override
  void dispose() {
    _bloodGroupController.dispose();
    _cityController.dispose();
    super.dispose();
  }

  Future<void> _search() async {
    setState(() => _isLoading = true);
    try {
      final donors = await _donorService.searchDonors(
        bloodGroup: _bloodGroupController.text.trim(),
        city: _cityController.text.trim(),
      );
      if (mounted) {
        setState(() => _donors = donors);
      }
    } catch (_) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Search failed. Please try again.')),
      );
    } finally {
      if (mounted) {
        setState(() => _isLoading = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return AppShell(
      title: 'Search Donors',
      selectedIndex: 1,
      body: Column(
        children: [
          TextField(
            controller: _bloodGroupController,
            decoration: const InputDecoration(
              labelText: 'Blood Group (e.g. A+)',
            ),
          ),
          const SizedBox(height: 12),
          TextField(
            controller: _cityController,
            decoration: const InputDecoration(labelText: 'City'),
          ),
          const SizedBox(height: 12),
          SizedBox(
            width: double.infinity,
            child: ElevatedButton(
              onPressed: _isLoading ? null : _search,
              child: const Text('Search'),
            ),
          ),
          const SizedBox(height: 12),
          Expanded(
            child: _isLoading
                ? const Center(child: CircularProgressIndicator())
                : _donors.isEmpty
                ? const Center(child: Text('No donors found yet.'))
                : ListView.builder(
                    itemCount: _donors.length,
                    itemBuilder: (context, index) {
                      final donor = _donors[index];
                      return Card(
                        child: ListTile(
                          title: Text(donor.name),
                          subtitle: Text('${donor.bloodGroup} • ${donor.city}'),
                          trailing: Text(donor.contact),
                        ),
                      );
                    },
                  ),
          ),
        ],
      ),
    );
  }
}
