import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:clinic_app/features/booking/providers/booking_provider.dart';

class DoctorListScreen extends ConsumerWidget {
  const DoctorListScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final doctorsAsync = ref.watch(doctorsProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Pilih Dokter')),
      body: doctorsAsync.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (e, _) => Center(child: Text('Gagal memuat dokter: $e')),
        data: (doctors) => doctors.isEmpty
            ? const Center(child: Text('Tidak ada dokter tersedia'))
            : ListView.builder(
                itemCount: doctors.length,
                itemBuilder: (context, index) {
                  final doctor = doctors[index];
                  return Card(
                    margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                    child: ListTile(
                      leading: const CircleAvatar(child: Icon(Icons.person)),
                      title: Text(doctor['name'] as String? ?? '-'),
                      subtitle: Text(doctor['specialization'] as String? ?? '-'),
                      trailing: const Icon(Icons.chevron_right),
                      onTap: () => context.go(
                        '/doctors/${doctor['id']}/book',
                        extra: doctor,
                      ),
                    ),
                  );
                },
              ),
      ),
    );
  }
}
