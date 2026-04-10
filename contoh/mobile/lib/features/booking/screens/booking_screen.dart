import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:clinic_app/features/booking/providers/booking_provider.dart';

class BookingScreen extends ConsumerWidget {
  final Map<String, dynamic> doctor;

  const BookingScreen({super.key, required this.doctor});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final doctorId = (doctor['id'] as num).toInt();
    final slotsAsync = ref.watch(slotsProvider(doctorId));
    final bookState = ref.watch(bookAppointmentProvider);
    final isBooking = bookState is AsyncLoading;

    return Scaffold(
      appBar: AppBar(title: Text('Booking — ${doctor['name'] ?? ''}')),
      body: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          // Doctor info card
          Padding(
            padding: const EdgeInsets.all(16),
            child: Row(
              children: [
                const CircleAvatar(radius: 28, child: Icon(Icons.person, size: 32)),
                const SizedBox(width: 16),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        doctor['name'] as String? ?? '-',
                        style: Theme.of(context).textTheme.titleMedium,
                      ),
                      Text(
                        doctor['specialization'] as String? ?? '-',
                        style: Theme.of(context).textTheme.bodySmall,
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
          const Divider(),
          // Status banners
          if (isBooking) const LinearProgressIndicator(),
          if (bookState is AsyncError)
            MaterialBanner(
              content: Text(
                bookState.error.toString().replaceAll('Exception:', '').trim(),
              ),
              backgroundColor: Colors.red.shade100,
              actions: [
                TextButton(
                  onPressed: () => ref.invalidate(bookAppointmentProvider),
                  child: const Text('Tutup'),
                ),
              ],
            ),
          const Padding(
            padding: EdgeInsets.symmetric(horizontal: 16, vertical: 8),
            child: Text(
              'Pilih Slot Tersedia',
              style: TextStyle(fontWeight: FontWeight.bold),
            ),
          ),
          // Slots list
          Expanded(
            child: slotsAsync.when(
              loading: () => const Center(child: CircularProgressIndicator()),
              error: (e, _) => Center(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Icon(Icons.error_outline, size: 48, color: Colors.red),
                    const SizedBox(height: 8),
                    Text('Gagal memuat slot: $e'),
                    const SizedBox(height: 8),
                    ElevatedButton(
                      onPressed: () => ref.invalidate(slotsProvider(doctorId)),
                      child: const Text('Coba lagi'),
                    ),
                  ],
                ),
              ),
              data: (slots) {
                if (slots.isEmpty) {
                  return const Center(child: Text('Tidak ada slot tersedia'));
                }
                return ListView.builder(
                  itemCount: slots.length,
                  itemBuilder: (context, index) {
                    final slot = slots[index];
                    final slotId = (slot['id'] as num).toInt();
                    return Card(
                      margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 6),
                      child: ListTile(
                        leading: const Icon(Icons.access_time),
                        title: Text('${slot['date'] ?? ''} ${slot['start_time'] ?? ''}'),
                        subtitle: Text('Selesai: ${slot['end_time'] ?? ''}'),
                        trailing: FilledButton(
                          onPressed: isBooking
                              ? null
                              : () async {
                                  await ref
                                      .read(bookAppointmentProvider.notifier)
                                      .book(slotId);
                                  final state = ref.read(bookAppointmentProvider);
                                  if (state is AsyncData && context.mounted) {
                                    ScaffoldMessenger.of(context).showSnackBar(
                                      const SnackBar(
                                        content: Text('Appointment berhasil dibuat!'),
                                        backgroundColor: Colors.green,
                                      ),
                                    );
                                    context.go('/home');
                                  }
                                },
                          child: const Text('Booking'),
                        ),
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
