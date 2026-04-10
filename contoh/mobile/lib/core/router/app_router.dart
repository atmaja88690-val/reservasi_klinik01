import 'package:flutter/foundation.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:clinic_app/features/auth/providers/auth_provider.dart';
import 'package:clinic_app/features/auth/screens/auth_screen.dart';
import 'package:clinic_app/features/home/screens/home_screen.dart';
import 'package:clinic_app/features/booking/screens/doctor_list_screen.dart';
import 'package:clinic_app/features/booking/screens/booking_screen.dart';
import 'package:clinic_app/features/appointments/screens/appointment_list_screen.dart';
import 'package:clinic_app/features/notifications/screens/notification_screen.dart';
import 'package:clinic_app/features/chat/screens/chat_screen.dart';

final appRouterProvider = Provider<GoRouter>((ref) {
  // Listen to auth state changes to trigger router refresh
  final authNotifier = ValueNotifier<AuthState>(ref.read(authProvider));
  ref.listen<AuthState>(authProvider, (_, next) {
    authNotifier.value = next;
  });

  return GoRouter(
    initialLocation: '/login',
    refreshListenable: authNotifier,
    redirect: (context, state) {
      final isAuthenticated = ref.read(authProvider).isAuthenticated;
      final isLoginRoute = state.matchedLocation == '/login';

      if (!isAuthenticated && !isLoginRoute) return '/login';
      if (isAuthenticated && isLoginRoute) return '/home';
      return null;
    },
    routes: [
      GoRoute(
        path: '/login',
        builder: (context, state) => const AuthScreen(),
      ),
      GoRoute(
        path: '/home',
        builder: (context, state) => const HomeScreen(),
      ),
      GoRoute(
        path: '/doctors',
        builder: (context, state) => const DoctorListScreen(),
      ),
      GoRoute(
        path: '/doctors/:doctorId/book',
        builder: (context, state) {
          final doctor = state.extra as Map<String, dynamic>;
          return BookingScreen(doctor: doctor);
        },
      ),
      GoRoute(
        path: '/appointments',
        builder: (context, state) => const AppointmentListScreen(),
      ),
      GoRoute(
        path: '/notifications',
        builder: (context, state) => const NotificationScreen(),
      ),
      GoRoute(
        path: '/chat/:sessionId',
        builder: (context, state) {
          final sessionId = int.parse(state.pathParameters['sessionId']!);
          return ChatScreen(sessionId: sessionId);
        },
      ),
    ],
  );
});
