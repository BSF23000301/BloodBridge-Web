import '../core/constants/api_endpoints.dart';
import 'api_client.dart';

class RequestService {
  final ApiClient _client = ApiClient();

  Future<Map<String, dynamic>> createBloodRequest({
    required String patientName,
    required String bloodGroup,
    required String units,
    required String hospital,
    required String city,
  }) async {
    return _client.post(ApiEndpoints.patientRequestBlood, {
      'patient_name': patientName,
      'blood_group': bloodGroup,
      'units': units,
      'hospital': hospital,
      'city': city,
    });
  }
}
