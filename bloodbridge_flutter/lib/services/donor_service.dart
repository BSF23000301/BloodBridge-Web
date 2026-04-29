import '../core/constants/api_endpoints.dart';
import '../models/donor.dart';
import 'api_client.dart';

class DonorService {
  final ApiClient _client = ApiClient();

  Future<List<Donor>> searchDonors({
    required String bloodGroup,
    required String city,
  }) async {
    final result = await _client.post(ApiEndpoints.searchDonors, {
      'blood_group': bloodGroup,
      'city': city,
    });

    final dynamic listData = result['data'] ?? result['donors'] ?? [];
    if (listData is! List) {
      return const [];
    }

    return listData
        .whereType<Map<String, dynamic>>()
        .map(Donor.fromJson)
        .toList();
  }
}
