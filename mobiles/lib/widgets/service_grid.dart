import 'package:flutter/material.dart';

class ServiceMenuGrid extends StatelessWidget {
  const ServiceMenuGrid({super.key});

  static const _menus = [
    _MenuItem(
      label: 'Banner',
      icon: Icons.photo_library_outlined,
      route: '/banners',
    ),
    _MenuItem(
      label: 'Layanan',
      icon: Icons.medical_services_outlined,
      route: '/services',
    ),
    _MenuItem(
      label: 'Jadwal',
      icon: Icons.access_time_outlined,
      route: '/book-appointment',
    ),
    _MenuItem(
      label: 'Chat',
      icon: Icons.chat_bubble_outline,
      route: '/chat',
    ),
    _MenuItem(
      label: 'Appointment',
      icon: Icons.calendar_today_outlined,
      route: '/book-appointment',
    ),
  ];

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Text(
          'Layanan Kami',
          style: TextStyle(
            fontSize: 14,
            fontWeight: FontWeight.bold,
            letterSpacing: 0.5,
            color: Colors.black87,
          ),
        ),
        const SizedBox(height: 12),
        Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: _menus.map((menu) {
            return _MenuBox(menu: menu);
          }).toList(),
        ),
      ],
    );
  }
}

class _MenuItem {
  final String label;
  final IconData icon;
  final String route;

  const _MenuItem({
    required this.label,
    required this.icon,
    required this.route,
  });
}

class _MenuBox extends StatelessWidget {
  final _MenuItem menu;

  const _MenuBox({required this.menu});

  @override
  Widget build(BuildContext context) {
    // Hitung lebar responsif: (lebar layar - padding kiri kanan - jarak antar item) / 5
    final screenWidth = MediaQuery.of(context).size.width;
    final itemWidth = (screenWidth - 32 - (4 * 8)) / 5;

    return GestureDetector(
      onTap: () => Navigator.pushNamed(context, menu.route),
      child: SizedBox(
        width: itemWidth,
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Container(
              width: itemWidth * 0.72,
              height: itemWidth * 0.72,
              decoration: BoxDecoration(
                color: const Color(0xFF0077B6).withValues(alpha: 0.1),
                borderRadius: BorderRadius.circular(14),
                border: Border.all(
                  color: const Color(0xFF0077B6).withValues(alpha: 0.2),
                  width: 1,
                ),
              ),
              child: Icon(
                menu.icon,
                color: const Color(0xFF0077B6),
                size: itemWidth * 0.35,
              ),
            ),
            const SizedBox(height: 6),
            Text(
              menu.label,
              textAlign: TextAlign.center,
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(
                fontSize: 10,
                height: 1.2,
                color: Colors.black87,
              ),
            ),
          ],
        ),
      ),
    );
  }
}
