import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:clinic_app/features/appointments/providers/appointment_provider.dart';

class AppointmentListScreen extends ConsumerWidget {
  const AppointmentListScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final appointmentsAsync = ref.watch(appointmentsProvider);
    final cancelState = ref.watch(cancelAppointmentProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Appointment Saya')),
      body: Column(
        children: [
          if (cancelState is AsyncLoading) const LinearProgressIndicator(),
          if (cancelState is AsyncError)
            Container(
              color: Colors.red.shade100,
              padding: const EdgeInsets.all(8),
              child: Text('Gagal membatalkan: ${cancelState.error}',
                  style: const TextStyle(color: Colors.red)),
            ),
          Expanded(
            child: appointmentsAsync.when(
              loading: () => const Center(child: CircularProgressIndicator()),
              error: (e, _) => Center(child: Text('Gagal memuat: $e')),
              data: (appointments) {
                if (appointments.isEmpty) {
                  return const Center(child: Text('Belum ada appointment'));
                }
                return ListView.builder(
                  itemCount: appointments.length,
                  itemBuilder: (context, index) {
                    final appt = appointments[index];
                    final slot = appt['slot'] as Map<String, dynamic>?;
                    final doctor = slot?['doctor'] as Map<String, dynamic>?;
                    final status = appt['status'] as String? ?? '-';
                    final canCancel = status == 'pending' || status == 'confirmed';

                    return Card(
                      margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                      child: ListTile(
                        leading: const Icon(Icons.event),
                        title: Text('Dr. ${doctor?['name'] ?? '-'}'),
                        subtitle: Text(
                          '${slot?['date'] ?? ''} ${slot?['start_time'] ?? ''}\nStatus: $status',
                        ),
                        isThreeLine: true,
                        trailing: canCancel
                            ? TextButton(
                                onPressed: cancelState is AsyncLoading
                                    ? null
                                    : () async {
                                        await ref
                                            .read(cancelAppointmentProvider.notifier)
                                            .cancel(appt['id'] as int);
                                        ref.invalidate(appointmentsProvider);
                                      },
                                child: const Text('Batalkan',
                                    style: TextStyle(color: Colors.red)),
                              )
                            : null,
                      ),
                    );
                  },
                );
              },
            ),
          ),
        ],
      ),
    );
  }
}
