import 'package:flutter/foundation.dart';
import '../models/appointment_model.dart';
import '../services/api_service.dart';

class AppointmentProvider extends ChangeNotifier {
  final List<AppointmentModel> _appointments = [];
  bool _isLoading = false;
  String? _errorMessage;

  List<AppointmentModel> get appointments => List.unmodifiable(_appointments);
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;

  Future<bool> createBooking({
    required int userId,
    required int serviceId,
    required String date,
    required String timeSlot,
    required String userName,
  }) async {
    _isLoading = true;
    notifyListeners();

    try {
      final appointment = await ApiService().createAppointment(
        userId: userId,
        serviceId: serviceId,
        date: date,
        timeSlot: timeSlot,
        userName: userName,
      );
      _appointments.add(appointment);
      _errorMessage = null;
      _isLoading = false;
      notifyListeners();
      return true;
    } catch (e) {
      _errorMessage = e.toString().replaceFirst('Exception: ', '');
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }
}
