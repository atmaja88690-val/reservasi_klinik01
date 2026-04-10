import 'dart:io';
import 'package:flutter/foundation.dart';

class AppConfig {
  static String get baseUrl {
    if (!kIsWeb && Platform.isAndroid) {
      // Device fisik: IP lokal komputer
      return 'http://192.168.0.128:8003/api';
    }
    return 'http://localhost:8003/api';
  }
}
