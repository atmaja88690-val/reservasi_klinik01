import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:clinic_app/features/notifications/providers/notification_provider.dart';

class NotificationScreen extends ConsumerWidget {
  const NotificationScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final notificationsAsync = ref.watch(notificationsProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Notifikasi')),
      body: notificationsAsync.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (e, _) => Center(child: Text('Gagal memuat: $e')),
        data: (notifications) {
          if (notifications.isEmpty) {
            return const Center(child: Text('Tidak ada notifikasi'));
          }
          return ListView.builder(
            itemCount: notifications.length,
            itemBuilder: (context, index) {
              final notif = notifications[index];
              final isRead = notif['is_read'] == true;
              return ListTile(
                leading: Icon(
                  Icons.notifications,
                  color: isRead ? Colors.grey : Colors.blue,
                ),
                title: Text(
                  notif['message'] as String? ?? '-',
                  style: TextStyle(
                    fontWeight: isRead ? FontWeight.normal : FontWeight.bold,
                  ),
                ),
                subtitle: Text(notif['type'] as String? ?? ''),
                trailing: isRead
                    ? null
                    : TextButton(
                        onPressed: () {
                          ref
                              .read(markReadProvider.notifier)
                              .markAsRead(notif['id'] as int);
                        },
                        child: const Text('Tandai dibaca'),
                      ),
              );
            },
          );
        },
      ),
    );
  }
}
