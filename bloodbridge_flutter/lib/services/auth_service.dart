import '../core/constants/api_endpoints.dart';
import 'api_client.dart';

class AuthService {
  final ApiClient _client = ApiClient();

  Future<Map<String, dynamic>> login({
    required String email,
    required String password,
  }) async {
    return _client.post(ApiEndpoints.login, {
      'email': email,
      'password': password,
    });
  }

  Future<Map<String, dynamic>> register({
    required String name,
    required String email,
    required String password,
    required String bloodGroup,
  }) async {
    return _client.post(ApiEndpoints.register, {
      'name': name,
      'email': email,
      'password': password,
      'blood_group': bloodGroup,
    });
  }
}
