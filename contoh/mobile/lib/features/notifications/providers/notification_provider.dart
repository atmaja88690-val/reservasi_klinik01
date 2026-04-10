import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:clinic_app/core/network/api_client.dart';

final notificationsProvider = FutureProvider<List<Map<String, dynamic>>>((ref) async {
  final dio = ref.read(dioProvider);
  final response = await dio.get('/notifications');
  final raw = response.data;
  final List<dynamic> list;
  if (raw is Map && raw['data'] is List) {
    list = raw['data'] as List<dynamic>;
  } else if (raw is List) {
    list = raw;
  } else {
    list = [];
  }
  return list.cast<Map<String, dynamic>>();
});

final unreadCountProvider = Provider<int>((ref) {
  final notifications = ref.watch(notificationsProvider).valueOrNull ?? [];
  return notifications.where((n) => n['is_read'] == false).length;
});

class MarkReadNotifier extends StateNotifier<AsyncValue<void>> {
  MarkReadNotifier(this._ref) : super(const AsyncValue.data(null));

  final Ref _ref;

  Future<void> markAsRead(int notificationId) async {
    state = const AsyncValue.loading();
    state = await AsyncValue.guard(() async {
      final dio = _ref.read(dioProvider);
      await dio.patch('/notifications/$notificationId/read');
    });
    _ref.invalidate(notificationsProvider);
  }
}

final markReadProvider =
    StateNotifierProvider<MarkReadNotifier, AsyncValue<void>>(
  (ref) => MarkReadNotifier(ref),
);
