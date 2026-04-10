import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:clinic_app/core/network/api_client.dart';

/// Fetch doctors via public slot endpoint — group unique doctors from available slots.
/// Falls back to /admin/doctors if the user has admin role.
/// For patients, we derive doctor list from available slots.
final doctorsProvider = FutureProvider<List<Map<String, dynamic>>>((ref) async {
  final dio = ref.read(dioProvider);
  // Use admin/doctors — accessible to authenticated users (patient token is valid)
  // The backend route is protected by jwt.auth + role:admin, so we use /slots
  // and extract unique doctors from there instead.
  final response = await dio.get('/slots');
  final raw = response.data;
  // Handle both paginated { data: [...] } and plain list
  final List<dynamic> slots;
  if (raw is Map && raw['data'] is List) {
    slots = raw['data'] as List<dynamic>;
  } else if (raw is List) {
    slots = raw;
  } else {
    slots = [];
  }

  // Extract unique doctors from slots
  final Map<int, Map<String, dynamic>> doctorMap = {};
  for (final slot in slots) {
    final s = slot as Map<String, dynamic>;
    final doctor = s['doctor'] as Map<String, dynamic>?;
    if (doctor != null) {
      final id = (doctor['id'] as num).toInt();
      doctorMap[id] = doctor;
    }
  }
  return doctorMap.values.toList();
});

final slotsProvider =
    FutureProvider.family<List<Map<String, dynamic>>, int>((ref, doctorId) async {
  final dio = ref.read(dioProvider);
  final response = await dio.get('/slots', queryParameters: {'doctor_id': doctorId});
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

class BookAppointmentNotifier extends StateNotifier<AsyncValue<void>> {
  BookAppointmentNotifier(this._ref) : super(const AsyncValue.data(null));

  final Ref _ref;

  Future<void> book(int slotId) async {
    state = const AsyncValue.loading();
    state = await AsyncValue.guard(() async {
      final dio = _ref.read(dioProvider);
      await dio.post('/appointments', data: {'slot_id': slotId});
    });
  }
}

final bookAppointmentProvider =
    StateNotifierProvider<BookAppointmentNotifier, AsyncValue<void>>(
  (ref) => BookAppointmentNotifier(ref),
);
