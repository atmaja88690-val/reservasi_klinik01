import 'dart:async';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:clinic_app/core/websocket/websocket_service.dart';
import 'package:clinic_app/features/auth/providers/auth_provider.dart';
import 'package:clinic_app/features/chat/providers/chat_provider.dart';

class ChatScreen extends ConsumerStatefulWidget {
  final int sessionId;

  const ChatScreen({super.key, required this.sessionId});

  @override
  ConsumerState<ChatScreen> createState() => _ChatScreenState();
}

class _ChatScreenState extends ConsumerState<ChatScreen> {
  final _controller = TextEditingController();
  final _scrollController = ScrollController();

  StreamSubscription? _wsSub;
  Timer? _pollTimer;
  bool _wsConnected = false;

  @override
  void initState() {
    super.initState();
    _initRealtime();
  }

  Future<void> _initRealtime() async {
    final ws = ref.read(webSocketServiceProvider);
    await ws.connect();

    if (ws.isConnected) {
      if (mounted) setState(() => _wsConnected = true);
      _wsSub = ws.subscribeToChatChannel(widget.sessionId).listen((payload) {
        ref
            .read(chatMessagesNotifierProvider(widget.sessionId).notifier)
            .addFromWebSocket(payload);
        _scrollToBottom();
      });
    } else {
      // Fallback: poll every 1 second (no Reverb)
      _pollTimer = Timer.periodic(const Duration(seconds: 1), (_) {
        ref
            .read(chatMessagesNotifierProvider(widget.sessionId).notifier)
            .refresh();
      });
    }
  }

  @override
  void dispose() {
    _wsSub?.cancel();
    _pollTimer?.cancel();
    if (_wsConnected) {
      ref
          .read(webSocketServiceProvider)
          .unsubscribeFromChatChannel(widget.sessionId);
    }
    _controller.dispose();
    _scrollController.dispose();
    super.dispose();
  }

  void _scrollToBottom() {
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (_scrollController.hasClients &&
          _scrollController.position.hasContentDimensions) {
        _scrollController.animateTo(
          _scrollController.position.maxScrollExtent,
          duration: const Duration(milliseconds: 200),
          curve: Curves.easeOut,
        );
      }
    });
  }

  Future<void> _send() async {
    final content = _controller.text.trim();
    if (content.isEmpty) return;

    final user = ref.read(authProvider).user;
    final userId = user?['id']?.toString() ?? '';
    final userName = user?['name'] as String? ?? 'Saya';

    _controller.clear();
    FocusScope.of(context).unfocus();

    final ok = await ref.read(sendMessageProvider.notifier).send(
          widget.sessionId,
          content,
          userId,
          userName,
        );
    if (ok) _scrollToBottom();
  }

  @override
  Widget build(BuildContext context) {
    final messagesAsync =
        ref.watch(chatMessagesNotifierProvider(widget.sessionId));
    final sendState = ref.watch(sendMessageProvider);
    final currentUserId = ref.watch(authProvider).user?['id']?.toString();

    // Auto-scroll when new messages arrive
    ref.listen(chatMessagesNotifierProvider(widget.sessionId), (_, __) {
      _scrollToBottom();
    });

    return Scaffold(
      appBar: AppBar(
        title: const Text('Chat'),
        actions: [
          Padding(
            padding: const EdgeInsets.only(right: 4),
            child: Tooltip(
              message: _wsConnected ? 'Realtime (WebSocket)' : 'Auto-refresh aktif',
              child: Icon(
                _wsConnected ? Icons.bolt : Icons.sync,
                size: 18,
                color: _wsConnected ? Colors.green : Colors.orange,
              ),
            ),
          ),
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: () => ref
                .read(chatMessagesNotifierProvider(widget.sessionId).notifier)
                .refresh(),
          ),
        ],
      ),
      body: Column(
        children: [
          if (sendState is AsyncError)
            MaterialBanner(
              content: Text('Gagal kirim: ${sendState.error}'),
              backgroundColor: Colors.red.shade100,
              actions: [
                TextButton(
                  onPressed: () => ref.invalidate(sendMessageProvider),
                  child: const Text('Tutup'),
                ),
              ],
            ),
          Expanded(
            child: messagesAsync.when(
              loading: () => const Center(child: CircularProgressIndicator()),
              error: (e, _) => Center(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Icon(Icons.error_outline, size: 40, color: Colors.red),
                    const SizedBox(height: 8),
                    Text('Gagal memuat: $e', textAlign: TextAlign.center),
                    const SizedBox(height: 8),
                    ElevatedButton(
                      onPressed: () => ref
                          .read(chatMessagesNotifierProvider(widget.sessionId)
                              .notifier)
                          .refresh(),
                      child: const Text('Coba lagi'),
                    ),
                  ],
                ),
              ),
              data: (messages) {
                if (messages.isEmpty) {
                  return const Center(
                      child: Text('Belum ada pesan. Mulai percakapan!'));
                }
                return ListView.builder(
                  controller: _scrollController,
                  padding:
                      const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                  itemCount: messages.length,
                  itemBuilder: (ctx, i) =>
                      _buildBubble(ctx, messages[i], currentUserId),
                );
              },
            ),
          ),
          Container(
            decoration: BoxDecoration(
              color: Theme.of(context).colorScheme.surface,
              border: Border(top: BorderSide(color: Colors.grey.shade300)),
            ),
            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 6),
            child: SafeArea(
              top: false,
              child: Row(
                children: [
                  Expanded(
                    child: TextField(
                      controller: _controller,
                      maxLength: 1000,
                      maxLines: null,
                      textInputAction: TextInputAction.send,
                      decoration: const InputDecoration(
                        hintText: 'Tulis pesan...',
                        border: OutlineInputBorder(),
                        contentPadding:
                            EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                        counterText: '',
                      ),
                      onSubmitted: (_) => _send(),
                    ),
                  ),
                  const SizedBox(width: 8),
                  sendState is AsyncLoading
                      ? const Padding(
                          padding: EdgeInsets.all(12),
                          child: SizedBox(
                            width: 24,
                            height: 24,
                            child: CircularProgressIndicator(strokeWidth: 2),
                          ),
                        )
                      : IconButton.filled(
                          icon: const Icon(Icons.send),
                          onPressed: _send,
                        ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildBubble(
    BuildContext context,
    Map<String, dynamic> msg,
    String? currentUserId,
  ) {
    final sender = msg['sender'] as Map<String, dynamic>?;
    final isMe = msg['sender_id']?.toString() == currentUserId;
    final isOptimistic = msg['id']?.toString().startsWith('tmp_') ?? false;

    return Align(
      alignment: isMe ? Alignment.centerRight : Alignment.centerLeft,
      child: Opacity(
        opacity: isOptimistic ? 0.7 : 1.0,
        child: Container(
          margin: const EdgeInsets.symmetric(vertical: 4),
          padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
          constraints:
              BoxConstraints(maxWidth: MediaQuery.of(context).size.width * 0.72),
          decoration: BoxDecoration(
            color: isMe
                ? Theme.of(context).colorScheme.primary
                : Colors.grey.shade200,
            borderRadius: BorderRadius.only(
              topLeft: const Radius.circular(12),
              topRight: const Radius.circular(12),
              bottomLeft: Radius.circular(isMe ? 12 : 0),
              bottomRight: Radius.circular(isMe ? 0 : 12),
            ),
          ),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              if (!isMe && sender != null)
                Padding(
                  padding: const EdgeInsets.only(bottom: 2),
                  child: Text(
                    sender['name'] as String? ?? 'Admin',
                    style: TextStyle(
                      fontSize: 11,
                      fontWeight: FontWeight.bold,
                      color: Colors.grey.shade700,
                    ),
                  ),
                ),
              Text(
                msg['content'] as String? ?? '',
                style:
                    TextStyle(color: isMe ? Colors.white : Colors.black87),
              ),
              const SizedBox(height: 2),
              Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Text(
                    _formatTime(msg['created_at'] as String?),
                    style: TextStyle(
                      fontSize: 10,
                      color: isMe ? Colors.white70 : Colors.grey.shade500,
                    ),
                  ),
                  if (isOptimistic) ...[
                    const SizedBox(width: 4),
                    Icon(Icons.access_time,
                        size: 10,
                        color: isMe ? Colors.white54 : Colors.grey.shade400),
                  ],
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }

  String _formatTime(String? iso) {
    if (iso == null) return '';
    try {
      final dt = DateTime.parse(iso).toLocal();
      return '${dt.hour.toString().padLeft(2, '0')}:'
          '${dt.minute.toString().padLeft(2, '0')}';
    } catch (_) {
      return '';
    }
  }
}
