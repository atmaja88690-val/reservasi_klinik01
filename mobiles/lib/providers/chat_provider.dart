import 'dart:async';
import 'package:flutter/foundation.dart';
import '../models/chat_message_model.dart';
import '../services/api_service.dart';

class ChatSessionProvider extends ChangeNotifier {
  final ApiService _api = ApiService();

  int? _sessionId;
  String _adminName = 'Admin';
  List<ChatMessageModel> _messages = [];
  bool _isLoading = false;
  bool _isSending = false;
  String? _error;
  Timer? _pollTimer;

  int?   get sessionId  => _sessionId;
  String get adminName  => _adminName;
  List<ChatMessageModel> get messages => List.unmodifiable(_messages);
  bool   get isLoading  => _isLoading;
  bool   get isSending  => _isSending;
  String? get error     => _error;
  bool   get hasSession => _sessionId != null;

  /// Inisiasi sesi chat dengan admin, lalu muat pesan awal
  Future<void> initSession() async {
    if (_isLoading) return;
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final result = await _api.initiateChat();
      _sessionId = result['session_id'] as int?;
      _adminName = result['admin_name'] as String? ?? 'Admin';

      // Muat semua pesan awal
      await _loadMessages();

      // Mulai polling setiap 3 detik
      _startPolling();
    } catch (e) {
      _error = e.toString().replaceFirst('Exception: ', '');
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<void> _loadMessages() async {
    if (_sessionId == null) return;
    final msgs = await _api.fetchChatMessages(_sessionId!);
    _messages = msgs;
    notifyListeners();
  }

  void _startPolling() {
    _pollTimer?.cancel();
    _pollTimer = Timer.periodic(const Duration(seconds: 3), (_) async {
      if (_sessionId == null) return;
      try {
        final lastId = _messages.isNotEmpty ? _messages.last.id : 0;
        final newMsgs = await _api.fetchChatMessages(_sessionId!, afterId: lastId);
        if (newMsgs.isNotEmpty) {
          _messages = [..._messages, ...newMsgs];
          notifyListeners();
        }
      } catch (_) {
        // Abaikan error polling — tidak ganggu UI
      }
    });
  }

  Future<bool> sendMessage(String content) async {
    if (_sessionId == null || content.trim().isEmpty) return false;
    _isSending = true;
    notifyListeners();

    try {
      final msg = await _api.sendChatMessage(_sessionId!, content.trim());
      _messages = [..._messages, msg];
      notifyListeners();
      return true;
    } catch (e) {
      _error = e.toString().replaceFirst('Exception: ', '');
      notifyListeners();
      return false;
    } finally {
      _isSending = false;
      notifyListeners();
    }
  }

  void clearError() {
    _error = null;
    notifyListeners();
  }

  @override
  void dispose() {
    _pollTimer?.cancel();
    super.dispose();
  }
}
