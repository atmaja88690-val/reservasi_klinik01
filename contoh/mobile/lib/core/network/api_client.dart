import 'package:dio/dio.dart';
import 'package:flutter/foundation.dart' show kIsWeb;
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:clinic_app/core/storage/secure_storage.dart';

/// Base URL resolves per platform:
/// - Web: same origin or localhost (CORS must be enabled on backend)
/// - Android emulator: 10.0.2.2 maps to host machine's localhost
/// - Windows/Desktop: localhost
String get _baseUrl {
  if (kIsWeb) return 'http://localhost:8001/api';
  return 'http://10.0.2.2:8001/api';
}

final dioProvider = Provider<Dio>((ref) {
  final dio = Dio(BaseOptions(
    baseUrl: _baseUrl,
    connectTimeout: const Duration(seconds: 15),
    receiveTimeout: const Duration(seconds: 15),
    headers: {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
    },
  ));

  dio.interceptors.add(
    InterceptorsWrapper(
      onRequest: (options, handler) async {
        final storage = ref.read(secureStorageProvider);
        final token = await storage.getToken();
        if (token != null) {
          options.headers['Authorization'] = 'Bearer $token';
        }
        handler.next(options);
      },
      onError: (error, handler) async {
        if (error.response?.statusCode == 401) {
          final storage = ref.read(secureStorageProvider);
          final token = await storage.getToken();
          if (token != null) {
            try {
              final refreshDio = Dio(BaseOptions(baseUrl: _baseUrl));
              final response = await refreshDio.post(
                '/auth/refresh',
                options: Options(headers: {'Authorization': 'Bearer $token'}),
              );
              final newToken = response.data['token'] as String;
              await storage.saveToken(newToken);
              error.requestOptions.headers['Authorization'] = 'Bearer $newToken';
              final retryResponse = await dio.fetch(error.requestOptions);
              handler.resolve(retryResponse);
              return;
            } catch (_) {
              await storage.deleteToken();
            }
          }
        }
        handler.next(error);
      },
    ),
  );

  return dio;
});
