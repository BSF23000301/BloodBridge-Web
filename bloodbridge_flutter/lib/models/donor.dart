class Donor {
  final String name;
  final String bloodGroup;
  final String city;
  final String contact;

  const Donor({
    required this.name,
    required this.bloodGroup,
    required this.city,
    required this.contact,
  });

  factory Donor.fromJson(Map<String, dynamic> json) {
    return Donor(
      name: (json['name'] ?? '').toString(),
      bloodGroup: (json['blood_group'] ?? '').toString(),
      city: (json['city'] ?? '').toString(),
      contact: (json['contact'] ?? '').toString(),
    );
  }
}
