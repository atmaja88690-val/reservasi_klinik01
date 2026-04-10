import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../providers/appointment_provider.dart';
import '../../providers/auth_provider.dart';

class BookingConfirmationScreen extends StatefulWidget {
  final String serviceName;
  final int serviceId;
  final String date;
  final String timeSlot;
  final String userName;
  final VoidCallback? onBookingConfirmed;

  const BookingConfirmationScreen({
    super.key,
    required this.serviceName,
    required this.serviceId,
    required this.date,
    required this.timeSlot,
    required this.userName,
    this.onBookingConfirmed,
  });

  @override
  State<BookingConfirmationScreen> createState() =>
      _BookingConfirmationScreenState();
}

class _BookingConfirmationScreenState
    extends State<BookingConfirmationScreen> {
  Future<void> _confirm() async {
    final authProvider = context.read<AuthProvider>();
    final appointmentProvider = context.read<AppointmentProvider>();
    final userId = authProvider.user?.id ?? 0;

    final success = await appointmentProvider.createBooking(
      userId: userId,
      serviceId: widget.serviceId,
      date: widget.date,
      timeSlot: widget.timeSlot,
      userName: widget.userName,
    );

    if (!mounted) return;

    if (success) {
      Navigator.of(context).popUntil((route) => route.isFirst);
      widget.onBookingConfirmed?.call();
    } else {
      final error =
          appointmentProvider.errorMessage ?? 'Booking gagal';
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(error), backgroundColor: Colors.red),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    final isLoading = context.watch<AppointmentProvider>().isLoading;

    return Scaffold(
      appBar: AppBar(
        title: const Text('Konfirmasi Booking'),
        backgroundColor: Colors.white,
        foregroundColor: const Color(0xFF0077B6),
        elevation: 0,
      ),
      body: Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text(
              'Ringkasan Pemesanan',
              style:
                  TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 20),
            _SummaryRow(label: 'Layanan', value: widget.serviceName),
            _SummaryRow(label: 'Tanggal', value: widget.date),
            _SummaryRow(label: 'Waktu', value: widget.timeSlot),
            _SummaryRow(label: 'Nama', value: widget.userName),
            const Spacer(),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: isLoading ? null : _confirm,
                child: isLoading
                    ? const SizedBox(
                        height: 20,
                        width: 20,
                        child: CircularProgressIndicator(
                          strokeWidth: 2,
                          color: Colors.white,
                        ),
                      )
                    : const Text('Konfirmasi Booking'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _SummaryRow extends StatelessWidget {
  final String label;
  final String value;

  const _SummaryRow({required this.label, required this.value});

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 80,
            child: Text(
              label,
              style:
                  const TextStyle(color: Colors.grey, fontSize: 14),
            ),
          ),
          const Text(': ', style: TextStyle(color: Colors.grey)),
          Expanded(
            child: Text(
              value,
              style: const TextStyle(
                  fontSize: 14, fontWeight: FontWeight.w500),
            ),
          ),
        ],
      ),
    );
  }
}
