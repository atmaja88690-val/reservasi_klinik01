import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:clinic_app/core/network/api_client.dart';

// ─── Messages notifier ────────────────────────────────────────────────────────

class ChatMessagesNotifier
    extends StateNotifier<AsyncValue<List<Map<String, dynamic>>>> {
  ChatMessagesNotifier(this._ref, this.sessionId)
      : super(const AsyncValue.loading()) {
    _load();
  }

  final Ref _ref;
  final int sessionId;

  Future<void> _load() async {
    try {
      final dio = _ref.read(dioProvider);
      final response = await dio.get('/chats/$sessionId/messages');
      final raw = response.data;
      final List<dynamic> list;
      if (raw is Map && raw['data'] is List) {
        list = raw['data'] as List<dynamic>;
      } else if (raw is List) {
        list = raw;
      } else {
        list = [];
      }
      state = AsyncValue.data(list.cast<Map<String, dynamic>>());
    } catch (e, st) {
      // Keep existing data on refresh error, only show error on first load
      if (state is AsyncLoading) {
        state = AsyncValue.error(e, st);
      }
    }
  }

  Future<void> refresh() => _load();

  /// Optimistic add — called immediately when user sends a message
  void addOptimistic(Map<String, dynamic> msg) {
    final current = state.valueOrNull ?? [];
    state = AsyncValue.data([...current, msg]);
  }

  /// Called by WebSocket when a new message arrives from the other side
  void addFromWebSocket(Map<String, dynamic> wsPayload) {
    final current = state.valueOrNull ?? [];
    final id = wsPayload['message_id']?.toString();
    // Dedup — skip if already in list
    if (id != null && current.any((m) => m['id']?.toString() == id)) return;

    final msg = {
      'id':              wsPayload['message_id'],
      'chat_session_id': wsPayload['chat_session_id'],
      'sender_id':       wsPayload['sender_id'],
      'recipient_id':    null,
      'content':         wsPayload['content'],
      'created_at':      wsPayload['created_at'],
      'sender': {
        'id':   wsPayload['sender_id'],
        'name': wsPayload['sender_name'] ?? 'Admin',
      },
    };
    state = AsyncValue.data([...current, msg]);
  }
}

final chatMessagesNotifierProvider = StateNotifierProvider.family<
    ChatMessagesNotifier,
    AsyncValue<List<Map<String, dynamic>>>,
    int>(
  (ref, sessionId) => ChatMessagesNotifier(ref, sessionId),
);

// ─── Send message ─────────────────────────────────────────────────────────────

class SendMessageNotifier extends StateNotifier<AsyncValue<void>> {
  SendMessageNotifier(this._ref) : super(const AsyncValue.data(null));

  final Ref _ref;

  Future<bool> send(
    int sessionId,
    String content,
    String currentUserId,
    String currentUserName,
  ) async {
    state = const AsyncValue.loading();

    // Optimistic update — show message immediately
    final optimistic = {
      'id':              'tmp_${DateTime.now().millisecondsSinceEpoch}',
      'chat_session_id': sessionId,
      'sender_id':       currentUserId,
      'recipient_id':    null,
      'content':         content,
      'created_at':      DateTime.now().toIso8601String(),
      'sender':          {'id': currentUserId, 'name': currentUserName},
    };
    _ref
        .read(chatMessagesNotifierProvider(sessionId).notifier)
        .addOptimistic(optimistic);

    // Send to backend
    state = await AsyncValue.guard(() async {
      final dio = _ref.read(dioProvider);
      await dio.post('/chats/$sessionId/messages', data: {'content': content});
    });

    if (state is AsyncError) {
      // On failure, refresh to remove optimistic message
      _ref.read(chatMessagesNotifierProvider(sessionId).notifier).refresh();
      return false;
    }

    // Sync real data from server (replaces tmp id with real id)
    _ref.read(chatMessagesNotifierProvider(sessionId).notifier).refresh();
    return true;
  }
}

final sendMessageProvider =
    StateNotifierProvider<SendMessageNotifier, AsyncValue<void>>(
  (ref) => SendMessageNotifier(ref),
);

// ─── Initiate chat session ────────────────────────────────────────────────────

class InitiateChatNotifier
    extends StateNotifier<AsyncValue<Map<String, dynamic>?>> {
  InitiateChatNotifier(this._ref) : super(const AsyncValue.data(null));

  final Ref _ref;

  Future<Map<String, dynamic>?> initiate() async {
    state = const AsyncValue.loading();
    Map<String, dynamic>? result;
    try {
      final dio = _ref.read(dioProvider);
      final response = await dio.post('/chats');
      final data = response.data;
      if (data is Map && data['data'] is Map) {
        result = Map<String, dynamic>.from(data['data'] as Map);
      }
      state = AsyncValue.data(result);
    } catch (e, st) {
      state = AsyncValue.error(e, st);
    }
    return result;
  }
}

final initiateChatProvider = StateNotifierProvider<InitiateChatNotifier,
    AsyncValue<Map<String, dynamic>?>>(
  (ref) => InitiateChatNotifier(ref),
);
