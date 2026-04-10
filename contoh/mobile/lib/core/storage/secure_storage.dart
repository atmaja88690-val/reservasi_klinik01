import 'package:flutter/foundation.dart' show kIsWeb;
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:shared_preferences/shared_preferences.dart';

const _tokenKey = 'jwt_token';

final secureStorageProvider = Provider<SecureStorageService>((ref) {
  return SecureStorageService();
});

/// Platform-aware storage:
/// - Web: SharedPreferences (flutter_secure_storage_web uses localStorage under the hood,
///   but we use SharedPreferences as a safe fallback for web compatibility)
/// - Android/Windows/Desktop: FlutterSecureStorage (encrypted keystore)
class SecureStorageService {
  // Android options: use EncryptedSharedPreferences
  static const _androidOptions = AndroidOptions(
    encryptedSharedPreferences: true,
  );

  // Windows options: use DPAPI
  static const _windowsOptions = WindowsOptions(
    useBackwardCompatibility: false,
  );

  final FlutterSecureStorage _secureStorage = const FlutterSecureStorage(
    aOptions: _androidOptions,
    wOptions: _windowsOptions,
  );

  Future<void> saveToken(String token) async {
    if (kIsWeb) {
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString(_tokenKey, token);
    } else {
      await _secureStorage.write(key: _tokenKey, value: token);
    }
  }

  Future<String?> getToken() async {
    if (kIsWeb) {
      final prefs = await SharedPreferences.getInstance();
      return prefs.getString(_tokenKey);
    } else {
      return _secureStorage.read(key: _tokenKey);
    }
  }

  Future<void> deleteToken() async {
    if (kIsWeb) {
      final prefs = await SharedPreferences.getInstance();
      await prefs.remove(_tokenKey);
    } else {
      await _secureStorage.delete(key: _tokenKey);
    }
  }
}
