import 'package:flutter/material.dart';
import '../services/api_service.dart';
import 'fuel_sale_screen.dart';

class DashboardScreen extends StatefulWidget {
  final ApiService apiService;

  const DashboardScreen({required this.apiService, super.key});

  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  Map<String, dynamic>? _summary;
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _loadDashboard();
  }

  Future<void> _loadDashboard() async {
    setState(() {
      _loading = true;
    });

    final summary = await widget.apiService.getDashboard();
    setState(() {
      _summary = summary;
      _loading = false;
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Station Dashboard')),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: _loading
            ? const Center(child: CircularProgressIndicator())
            : Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text('Total Sales: ${_summary?['total_sales'] ?? 0}', style: const TextStyle(fontSize: 18)),
                  const SizedBox(height: 8),
                  Text('Total Liters Sold: ${_summary?['total_liters'] ?? 0}', style: const TextStyle(fontSize: 18)),
                  const SizedBox(height: 12),
                  const Text('Fuel Levels', style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 8),
                  Expanded(
                    child: ListView.builder(
                      itemCount: (_summary?['fuel_levels'] as List?)?.length ?? 0,
                      itemBuilder: (context, index) {
                        final item = (_summary?['fuel_levels'] as List)[index];
                        return ListTile(
                          title: Text(item['name'] ?? 'Fuel'),
                          subtitle: Text('Stock: ${item['stock_liters']} L  Reorder: ${item['reorder_level']} L'),
                        );
                      },
                    ),
                  ),
                ],
              ),
      ),
      floatingActionButton: FloatingActionButton(
        child: const Icon(Icons.local_gas_station),
        onPressed: () {
          Navigator.push(
            context,
            MaterialPageRoute(builder: (_) => FuelSaleScreen(apiService: widget.apiService)),
          );
        },
      ),
    );
  }
}
