import 'dart:convert';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:http/http.dart' as http;
import '../config/app_config.dart';
import '../models/banner_model.dart';
import '../models/service_model.dart';
import '../models/message_model.dart';
import '../models/appointment_model.dart';
import '../models/chat_message_model.dart';

class ApiService {
  final _storage = const FlutterSecureStorage();

  Future<Map<String, String>> _authHeaders() async {
    final token = await _storage.read(key: 'auth_token');
    return {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      if (token != null) 'Authorization': 'Bearer $token',
    };
  }

  Future<List<BannerModel>> fetchBanners() async {
    try {
      final response = await http
          .get(Uri.parse('${AppConfig.baseUrl}/banners'),
              headers: await _authHeaders())
          .timeout(const Duration(seconds: 10));
      if (response.statusCode != 200) {
        throw Exception('Gagal memuat banner (${response.statusCode})');
      }
      final List<dynamic> data = jsonDecode(response.body);
      return data.map((e) => BannerModel.fromJson(e)).toList();
    } catch (e) {
      if (e is Exception) rethrow;
      throw Exception('Koneksi gagal. Periksa jaringan Anda.');
    }
  }

  Future<List<ServiceModel>> fetchServices() async {
    try {
      final response = await http
          .get(Uri.parse('${AppConfig.baseUrl}/services'),
              headers: await _authHeaders())
          .timeout(const Duration(seconds: 10));
      if (response.statusCode != 200) {
        throw Exception('Gagal memuat layanan (${response.statusCode})');
      }
      final List<dynamic> data = jsonDecode(response.body);
      return data.map((e) => ServiceModel.fromJson(e)).toList();
    } catch (e) {
      if (e is Exception) rethrow;
      throw Exception('Koneksi gagal. Periksa jaringan Anda.');
    }
  }

  Future<Map<String, dynamic>> fetchAppointmentSlots() async {
    try {
      final response = await http
          .get(Uri.parse('${AppConfig.baseUrl}/appointment-slots'),
              headers: await _authHeaders())
          .timeout(const Duration(seconds: 10));
      if (response.statusCode != 200) {
        throw Exception('Gagal memuat slot (${response.statusCode})');
      }
      return jsonDecode(response.body) as Map<String, dynamic>;
    } catch (e) {
      if (e is Exception) rethrow;
      throw Exception('Koneksi gagal. Periksa jaringan Anda.');
    }
  }

  Future<List<MessageModel>> fetchMessages() async {
    try {
      final response = await http
          .get(Uri.parse('${AppConfig.baseUrl}/messages'),
              headers: await _authHeaders())
          .timeout(const Duration(seconds: 10));
      if (response.statusCode != 200) {
        throw Exception('Gagal memuat pesan (${response.statusCode})');
      }
      final List<dynamic> data = jsonDecode(response.body);
      return data.map((e) => MessageModel.fromJson(e)).toList();
    } catch (e) {
      if (e is Exception) rethrow;
      throw Exception('Koneksi gagal. Periksa jaringan Anda.');
    }
  }

  Future<Map<String, dynamic>> fetchChatResponses() async {
    try {
      final response = await http
          .get(Uri.parse('${AppConfig.baseUrl}/chat-responses'),
              headers: await _authHeaders())
          .timeout(const Duration(seconds: 10));
      if (response.statusCode != 200) {
        throw Exception('Gagal memuat chat responses (${response.statusCode})');
      }
      return jsonDecode(response.body) as Map<String, dynamic>;
    } catch (e) {
      if (e is Exception) rethrow;
      throw Exception('Koneksi gagal. Periksa jaringan Anda.');
    }
  }

  Future<AppointmentModel> createAppointment({
    required int userId,
    required int serviceId,
    required String date,
    required String timeSlot,
    required String userName,
  }) async {
    try {
      final headers = await _authHeaders();
      final response = await http
          .post(
            Uri.parse('${AppConfig.baseUrl}/appointments'),
            headers: headers,
            body: jsonEncode({
              'user_id': userId,
              'service_id': serviceId,
              'date': date,
              'time_slot': timeSlot,
              'user_name': userName,
            }),
          )
          .timeout(const Duration(seconds: 10));
      if (response.statusCode == 201) {
        return AppointmentModel.fromJson(
            jsonDecode(response.body) as Map<String, dynamic>);
      }
      throw Exception('Gagal membuat appointment (${response.statusCode})');
    } catch (e) {
      if (e is Exception) rethrow;
      throw Exception('Koneksi gagal. Periksa jaringan Anda.');
    }
  }

  // ── Chat ──────────────────────────────────────────────────────────────────

  /// Inisiasi sesi chat, kembalikan session_id
  Future<Map<String, dynamic>> initiateChat() async {
    try {
      final headers = await _authHeaders();
      final response = await http
          .post(Uri.parse('${AppConfig.baseUrl}/chat/initiate'), headers: headers)
          .timeout(const Duration(seconds: 10));
      if (response.statusCode == 201) {
        return jsonDecode(response.body) as Map<String, dynamic>;
      }
      throw Exception('Gagal memulai chat (${response.statusCode})');
    } catch (e) {
      if (e is Exception) rethrow;
      throw Exception('Koneksi gagal. Periksa jaringan Anda.');
    }
  }

  /// Ambil pesan dalam sesi. [afterId] untuk polling incremental.
  Future<List<ChatMessageModel>> fetchChatMessages(int sessionId, {int afterId = 0}) async {
    try {
      final headers = await _authHeaders();
      final uri = Uri.parse(
        '${AppConfig.baseUrl}/chat/$sessionId/messages${afterId > 0 ? '?after=$afterId' : ''}',
      );
      final response = await http
          .get(uri, headers: headers)
          .timeout(const Duration(seconds: 10));
      if (response.statusCode == 200) {
        final body = jsonDecode(response.body) as Map<String, dynamic>;
        final list = body['data'] as List<dynamic>;
        return list.map((e) => ChatMessageModel.fromJson(e as Map<String, dynamic>)).toList();
      }
      throw Exception('Gagal memuat pesan (${response.statusCode})');
    } catch (e) {
      if (e is Exception) rethrow;
      throw Exception('Koneksi gagal. Periksa jaringan Anda.');
    }
  }

  /// Kirim pesan dalam sesi
  Future<ChatMessageModel> sendChatMessage(int sessionId, String content) async {
    try {
      final headers = await _authHeaders();
      final response = await http
          .post(
            Uri.parse('${AppConfig.baseUrl}/chat/$sessionId/messages'),
            headers: headers,
            body: jsonEncode({'content': content}),
          )
          .timeout(const Duration(seconds: 10));
      if (response.statusCode == 201) {
        return ChatMessageModel.fromJson(
            jsonDecode(response.body) as Map<String, dynamic>);
      }
      throw Exception('Gagal mengirim pesan (${response.statusCode})');
    } catch (e) {
      if (e is Exception) rethrow;
      throw Exception('Koneksi gagal. Periksa jaringan Anda.');
    }
  }
}
