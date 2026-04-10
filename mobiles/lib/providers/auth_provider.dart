import 'package:flutter/foundation.dart';
import '../models/auth_model.dart';
import '../services/auth_service.dart';

class AuthProvider extends ChangeNotifier {
  final _authService = AuthService();

  AuthUser? _user;
  bool _isLoading = false;
  String? _errorMessage;

  AuthUser? get user => _user;
  bool get isLoggedIn => _user != null;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;

  Future<void> checkAuthStatus() async {
    _isLoading = true;
    notifyListeners();
    try {
      final token = await _authService.getToken();
      if (token != null) {
        _user = await _authService.getMe();
      }
    } catch (_) {
      await _authService.deleteToken();
      _user = null;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<bool> login(String email, String password) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();
    try {
      final result = await _authService.login(email: email, password: password);
      final statusCode = result['_statusCode'] as int? ?? 0;

      if (statusCode == 200 && result.containsKey('token')) {
        await _authService.saveToken(result['token'] as String);
        _user = AuthUser.fromJson(result['user'] as Map<String, dynamic>);
        return true;
      }
      _errorMessage = result['message'] as String? ?? 'Login gagal';
      return false;
    } catch (e) {
      _errorMessage = e.toString().replaceFirst('Exception: ', '');
      return false;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<bool> register(
    String name,
    String email,
    String password,
    String passwordConfirmation,
  ) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();
    try {
      final result = await _authService.register(
        name: name,
        email: email,
        password: password,
        passwordConfirmation: passwordConfirmation,
      );

      final statusCode = result['_statusCode'] as int? ?? 0;

      if (statusCode == 201 && result.containsKey('token')) {
        await _authService.saveToken(result['token'] as String);
        _user = AuthUser.fromJson(result['user'] as Map<String, dynamic>);
        return true;
      }

      // Handle 422 validation errors
      if (result.containsKey('errors')) {
        final errors = result['errors'] as Map<String, dynamic>;
        // Flatten first error message from each field
        final messages = errors.values
            .map((v) => (v as List).first.toString())
            .join(', ');
        _errorMessage = messages;
      } else {
        _errorMessage = result['message'] as String? ?? 'Registrasi gagal';
      }
      return false;
    } catch (e) {
      _errorMessage = e.toString().replaceFirst('Exception: ', '');
      return false;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<void> logout() async {
    _isLoading = true;
    notifyListeners();
    try {
      await _authService.logout();
    } finally {
      await _authService.deleteToken();
      _user = null;
      _isLoading = false;
      notifyListeners();
    }
  }
}
