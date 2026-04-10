import 'package:flutter/material.dart';
import '../../services/api_service.dart';
import '../../models/banner_model.dart';

class BannersScreen extends StatefulWidget {
  const BannersScreen({super.key});

  @override
  State<BannersScreen> createState() => _BannersScreenState();
}

class _BannersScreenState extends State<BannersScreen> {
  List<BannerModel> _banners = [];
  bool _loading = true;
  String? _error;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() { _loading = true; _error = null; });
    try {
      final data = await ApiService().fetchBanners();
      if (mounted) setState(() { _banners = data; _loading = false; });
    } catch (e) {
      if (mounted) setState(() { _loading = false; _error = e.toString().replaceFirst('Exception: ', ''); });
    }
  }

  Color _parseColor(String hex) {
    try {
      return Color(int.parse('FF${hex.replaceAll('#', '')}', radix: 16));
    } catch (_) {
      return const Color(0xFF0077B6);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Banner Promo')),
      body: _loading
          ? const Center(child: CircularProgressIndicator(color: Color(0xFF0077B6)))
          : _error != null
              ? Center(child: Column(mainAxisSize: MainAxisSize.min, children: [
                  const Icon(Icons.error_outline, color: Colors.red, size: 48),
                  const SizedBox(height: 12),
                  Text(_error!, textAlign: TextAlign.center),
                  const SizedBox(height: 16),
                  ElevatedButton(onPressed: _load, child: const Text('Coba Lagi')),
                ]))
              : _banners.isEmpty
                  ? const Center(child: Text('Belum ada banner'))
                  : ListView.builder(
                      padding: const EdgeInsets.all(16),
                      itemCount: _banners.length,
                      itemBuilder: (context, i) {
                        final b = _banners[i];
                        final bg = _parseColor(b.color);
                        return Container(
                          margin: const EdgeInsets.only(bottom: 16),
                          decoration: BoxDecoration(
                            gradient: LinearGradient(
                              colors: [bg, bg.withValues(alpha: 0.75)],
                              begin: Alignment.topLeft,
                              end: Alignment.bottomRight,
                            ),
                            borderRadius: BorderRadius.circular(16),
                          ),
                          padding: const EdgeInsets.all(18),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(b.title, style: const TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.bold)),
                              if (b.subtitle.isNotEmpty) ...[
                                const SizedBox(height: 6),
                                Text(b.subtitle, style: const TextStyle(color: Colors.white70, fontSize: 13)),
                              ],
                              if (b.discountPrice.isNotEmpty) ...[
                                const SizedBox(height: 10),
                                Row(children: [
                                  if (b.originalPrice.isNotEmpty) ...[
                                    Text(b.originalPrice, style: const TextStyle(color: Colors.white54, fontSize: 12, decoration: TextDecoration.lineThrough, decorationColor: Colors.white54)),
                                    const SizedBox(width: 8),
                                  ],
                                  Text(b.discountPrice, style: const TextStyle(color: Color(0xFFFFD700), fontSize: 16, fontWeight: FontWeight.bold)),
                                ]),
                              ],
                              if (b.note.isNotEmpty) ...[
                                const SizedBox(height: 6),
                                Container(
                                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                                  decoration: BoxDecoration(color: Colors.white24, borderRadius: BorderRadius.circular(12)),
                                  child: Text(b.note, style: const TextStyle(color: Colors.white, fontSize: 11)),
                                ),
                              ],
                            ],
                          ),
                        );
                      },
                    ),
    );
  }
}
