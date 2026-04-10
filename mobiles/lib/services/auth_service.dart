import 'dart:convert';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:http/http.dart' as http;
import '../config/app_config.dart';
import '../models/auth_model.dart';

class AuthService {
  final _storage = const FlutterSecureStorage();
  static const _tokenKey = 'auth_token';

  Future<void> saveToken(String token) async {
    await _storage.write(key: _tokenKey, value: token);
  }

  Future<String?> getToken() async {
    return await _storage.read(key: _tokenKey);
  }

  Future<void> deleteToken() async {
    await _storage.delete(key: _tokenKey);
  }

  Future<Map<String, dynamic>> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    try {
      final response = await http
          .post(
            Uri.parse('${AppConfig.baseUrl}/auth/register'),
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
            },
            body: jsonEncode({
              'name': name,
              'email': email,
              'password': password,
              'password_confirmation': passwordConfirmation,
            }),
          )
          .timeout(const Duration(seconds: 10));
      final decoded = jsonDecode(response.body) as Map<String, dynamic>;
      // Attach status code so caller can inspect it
      decoded['_statusCode'] = response.statusCode;
      return decoded;
    } on Exception {
      throw Exception('Koneksi gagal. Periksa jaringan Anda.');
    }
  }

  Future<Map<String, dynamic>> login({
    required String email,
    required String password,
  }) async {
    try {
      final response = await http
          .post(
            Uri.parse('${AppConfig.baseUrl}/auth/login'),
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
            },
            body: jsonEncode({'email': email, 'password': password}),
          )
          .timeout(const Duration(seconds: 10));
      final decoded = jsonDecode(response.body) as Map<String, dynamic>;
      decoded['_statusCode'] = response.statusCode;
      return decoded;
    } on Exception {
      throw Exception('Koneksi gagal. Periksa jaringan Anda.');
    }
  }

  Future<void> logout() async {
    final token = await getToken();
    if (token == null) return;
    try {
      await http
          .post(
            Uri.parse('${AppConfig.baseUrl}/auth/logout'),
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'Authorization': 'Bearer $token',
            },
          )
          .timeout(const Duration(seconds: 10));
    } catch (_) {
      // Ignore network errors on logout
    }
  }

  Future<AuthUser> getMe() async {
    final token = await getToken();
    if (token == null) throw Exception('Unauthenticated');
    try {
      final response = await http
          .get(
            Uri.parse('${AppConfig.baseUrl}/auth/me'),
            headers: {
              'Accept': 'application/json',
              'Authorization': 'Bearer $token',
            },
          )
          .timeout(const Duration(seconds: 10));
      if (response.statusCode == 401) throw Exception('Unauthenticated');
      return AuthUser.fromJson(
          jsonDecode(response.body) as Map<String, dynamic>);
    } on Exception {
      rethrow;
    } catch (e) {
      throw Exception('Koneksi gagal. Periksa jaringan Anda.');
    }
  }
}
