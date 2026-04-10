import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:clinic_app/core/network/api_client.dart';

final appointmentsProvider = FutureProvider<List<Map<String, dynamic>>>((ref) async {
  final dio = ref.read(dioProvider);
  final response = await dio.get('/appointments');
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

class CancelAppointmentNotifier extends StateNotifier<AsyncValue<void>> {
  CancelAppointmentNotifier(this._ref) : super(const AsyncValue.data(null));

  final Ref _ref;

  Future<void> cancel(int appointmentId) async {
    state = const AsyncValue.loading();
    state = await AsyncValue.guard(() async {
      final dio = _ref.read(dioProvider);
      await dio.patch('/appointments/$appointmentId/cancel');
    });
  }
}

final cancelAppointmentProvider =
    StateNotifierProvider<CancelAppointmentNotifier, AsyncValue<void>>(
  (ref) => CancelAppointmentNotifier(ref),
);
