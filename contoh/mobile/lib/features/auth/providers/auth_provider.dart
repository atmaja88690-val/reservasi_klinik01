import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:clinic_app/core/network/api_client.dart';
import 'package:clinic_app/core/storage/secure_storage.dart';

class AuthState {
  final String? token;
  final Map<String, dynamic>? user;
  final bool isLoading;
  final String? error;

  const AuthState({
    this.token,
    this.user,
    this.isLoading = false,
    this.error,
  });

  bool get isAuthenticated => token != null;

  AuthState copyWith({
    String? token,
    Map<String, dynamic>? user,
    bool? isLoading,
    String? error,
    bool clearToken = false,
    bool clearUser = false,
    bool clearError = false,
  }) {
    return AuthState(
      token: clearToken ? null : (token ?? this.token),
      user: clearUser ? null : (user ?? this.user),
      isLoading: isLoading ?? this.isLoading,
      error: clearError ? null : (error ?? this.error),
    );
  }
}

class AuthNotifier extends StateNotifier<AuthState> {
  final Ref _ref;

  AuthNotifier(this._ref) : super(const AuthState()) {
    _restoreSession();
  }

  Future<void> _restoreSession() async {
    final storage = _ref.read(secureStorageProvider);
    final token = await storage.getToken();
    if (token != null) {
      state = state.copyWith(token: token);
    }
  }

  Future<bool> login(String email, String password) async {
    state = state.copyWith(isLoading: true, clearError: true);
    try {
      final dio = _ref.read(dioProvider);
      final response = await dio.post('/auth/login', data: {
        'email': email,
        'password': password,
      });

      final token = response.data['token'] as String;
      final user = response.data['user'] as Map<String, dynamic>?;

      final storage = _ref.read(secureStorageProvider);
      await storage.saveToken(token);

      state = state.copyWith(token: token, user: user, isLoading: false);
      return true;
    } on DioException catch (e) {
      final message = e.response?.data?['message'] as String? ??
          'Login gagal. Periksa email dan password Anda.';
      state = state.copyWith(isLoading: false, error: message);
      return false;
    } catch (_) {
      state = state.copyWith(isLoading: false, error: 'Terjadi kesalahan. Coba lagi.');
      return false;
    }
  }

  Future<void> logout() async {
    try {
      final dio = _ref.read(dioProvider);
      await dio.post('/auth/logout');
    } catch (_) {
      // Ignore logout API errors — still clear local session
    } finally {
      final storage = _ref.read(secureStorageProvider);
      await storage.deleteToken();
      state = const AuthState();
    }
  }
}

final authProvider = StateNotifierProvider<AuthNotifier, AuthState>((ref) {
  return AuthNotifier(ref);
});
