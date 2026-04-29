import 'dart:async';
import 'dart:convert';
import 'dart:io';

import 'package:http/http.dart' as http;

class ApiException implements Exception {
  final String message;
  const ApiException(this.message);

  @override
  String toString() => message;
}

class ApiClient {
  final Map<String, String> _headers = {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  };

  Future<Map<String, dynamic>> post(
    String url,
    Map<String, dynamic> body,
  ) async {
    try {
      final response = await http
          .post(Uri.parse(url), headers: _headers, body: jsonEncode(body))
          .timeout(const Duration(seconds: 15));
      return _decodeResponse(response);
    } on SocketException {
      throw const ApiException(
        'Cannot reach server. Check API URL, internet permission, and XAMPP.',
      );
    } on HttpException {
      throw const ApiException('Server connection failed.');
    } on FormatException {
      throw const ApiException('Server returned invalid JSON response.');
    } on TimeoutException {
      throw const ApiException('Server request timed out.');
    }
  }

  Future<Map<String, dynamic>> get(String url) async {
    try {
      final response = await http
          .get(Uri.parse(url), headers: _headers)
          .timeout(const Duration(seconds: 15));
      return _decodeResponse(response);
    } on SocketException {
      throw const ApiException(
        'Cannot reach server. Check API URL, internet permission, and XAMPP.',
      );
    } on HttpException {
      throw const ApiException('Server connection failed.');
    } on FormatException {
      throw const ApiException('Server returned invalid JSON response.');
    } on TimeoutException {
      throw const ApiException('Server request timed out.');
    }
  }

  Map<String, dynamic> _decodeResponse(http.Response response) {
    final String raw = response.body.isEmpty ? '{}' : response.body;
    final dynamic parsed = jsonDecode(raw);

    if (parsed is Map<String, dynamic>) {
      return {'statusCode': response.statusCode, ...parsed};
    }

    return {'statusCode': response.statusCode, 'data': parsed};
  }
}
