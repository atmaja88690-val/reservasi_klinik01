import 'dart:async';
import 'dart:convert';
import 'package:flutter/foundation.dart' show kIsWeb;
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:web_socket_channel/web_socket_channel.dart';

/// Reverb WebSocket host — same logic as API base URL
String get _reverbHost => kIsWeb ? 'localhost' : '10.0.2.2';
const int _reverbPort = 8080;
const String _reverbAppKey = 'clinic-app-key';

final webSocketServiceProvider = Provider<WebSocketService>((ref) {
  final svc = WebSocketService();
  ref.onDispose(svc.disconnect);
  return svc;
});

class WebSocketService {
  WebSocketChannel? _channel;
  StreamSubscription? _sub;
  final _controllers = <String, StreamController<Map<String, dynamic>>>{};
  bool _connected = false;

  /// Connect to Reverb. Call once after login.
  Future<void> connect() async {
    if (_connected) return;
    final uri = Uri.parse(
      'ws://$_reverbHost:$_reverbPort/app/$_reverbAppKey'
      '?protocol=7&client=dart&version=1.0&flash=false',
    );
    try {
      _channel = WebSocketChannel.connect(uri);
      await _channel!.ready;
      _connected = true;
      _sub = _channel!.stream.listen(
        _onData,
        onError: (_) => _connected = false,
        onDone: () => _connected = false,
      );
    } catch (_) {
      _connected = false;
    }
  }

  bool get isConnected => _connected;

  /// Subscribe to a public chat channel and get a stream of new messages.
  Stream<Map<String, dynamic>> subscribeToChatChannel(int sessionId) {
    final channel = 'chat.$sessionId';
    _controllers[channel] ??= StreamController<Map<String, dynamic>>.broadcast();

    if (_connected) {
      _send({'event': 'pusher:subscribe', 'data': {'channel': channel}});
    }

    return _controllers[channel]!.stream;
  }

  void unsubscribeFromChatChannel(int sessionId) {
    final channel = 'chat.$sessionId';
    if (_connected) {
      _send({'event': 'pusher:unsubscribe', 'data': {'channel': channel}});
    }
    _controllers[channel]?.close();
    _controllers.remove(channel);
  }

  void _onData(dynamic raw) {
    try {
      final decoded = jsonDecode(raw as String) as Map<String, dynamic>;
      final event = decoded['event'] as String?;
      final channelName = decoded['channel'] as String?;

      // Only handle our custom new.message event
      if (event != 'new.message' && event != 'App\\Events\\NewMessage') return;
      if (channelName == null) return;

      final dataRaw = decoded['data'];
      final Map<String, dynamic> data;
      if (dataRaw is String) {
        data = jsonDecode(dataRaw) as Map<String, dynamic>;
      } else if (dataRaw is Map) {
        data = Map<String, dynamic>.from(dataRaw);
      } else {
        return;
      }

      _controllers[channelName]?.add(data);
    } catch (_) {
      // Ignore malformed frames
    }
  }

  void _send(Map<String, dynamic> data) {
    if (_connected) {
      _channel?.sink.add(jsonEncode(data));
    }
  }

  void disconnect() {
    _sub?.cancel();
    _channel?.sink.close();
    for (final c in _controllers.values) {
      c.close();
    }
    _controllers.clear();
    _connected = false;
  }
}
