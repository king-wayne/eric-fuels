import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import '../services/api_service.dart';
import '../widgets/primary_button.dart';

class FuelSaleScreen extends StatefulWidget {
  final ApiService apiService;

  const FuelSaleScreen({required this.apiService, super.key});

  @override
  State<FuelSaleScreen> createState() => _FuelSaleScreenState();
}

class _FuelSaleScreenState extends State<FuelSaleScreen> {
  final _formKey = GlobalKey<FormState>();
  final _stationController = TextEditingController();
  final _fuelProductController = TextEditingController();
  final _litersController = TextEditingController();
  final _priceController = TextEditingController();
  final _paymentMethodController = TextEditingController();
  bool _saving = false;
  String? _message;

  Future<void> _saveSale() async {
    if (!_formKey.currentState!.validate()) return;

    setState(() {
      _saving = true;
    });

    final response = await http.post(
      Uri.parse('${widget.apiService.baseUrl}/sales'),
      headers: widget.apiService.headers,
      body: jsonEncode({
        'station_id': int.parse(_stationController.text),
        'fuel_product_id': int.parse(_fuelProductController.text),
        'liters': double.parse(_litersController.text),
        'unit_price': double.parse(_priceController.text),
        'payment_method': _paymentMethodController.text,
        'sale_time': DateTime.now().toIso8601String(),
      }),
    );

    if (response.statusCode == 201 || response.statusCode == 200) {
      setState(() {
        _message = 'Sale recorded successfully.';
      });
    } else {
      setState(() {
        _message = 'Failed to record sale.';
      });
    }

    setState(() {
      _saving = false;
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Record Fuel Sale')),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Form(
          key: _formKey,
          child: Column(
            children: [
              TextFormField(
                controller: _stationController,
                decoration: const InputDecoration(labelText: 'Station ID'),
                keyboardType: TextInputType.number,
                validator: (value) => value == null || value.isEmpty ? 'Station ID is required' : null,
              ),
              TextFormField(
                controller: _fuelProductController,
                decoration: const InputDecoration(labelText: 'Fuel Product ID'),
                keyboardType: TextInputType.number,
                validator: (value) => value == null || value.isEmpty ? 'Fuel product is required' : null,
              ),
              TextFormField(
                controller: _litersController,
                decoration: const InputDecoration(labelText: 'Liters'),
                keyboardType: TextInputType.number,
                validator: (value) => value == null || value.isEmpty ? 'Liters are required' : null,
              ),
              TextFormField(
                controller: _priceController,
                decoration: const InputDecoration(labelText: 'Unit Price'),
                keyboardType: TextInputType.number,
                validator: (value) => value == null || value.isEmpty ? 'Unit price is required' : null,
              ),
              TextFormField(
                controller: _paymentMethodController,
                decoration: const InputDecoration(labelText: 'Payment Method'),
                validator: (value) => value == null || value.isEmpty ? 'Payment method required' : null,
              ),
              const SizedBox(height: 20),
              PrimaryButton(
                text: _saving ? 'Saving...' : 'Record Sale',
                onPressed: _saving ? null : _saveSale,
              ),
              if (_message != null) ...[
                const SizedBox(height: 16),
                Text(_message!),
              ]
            ],
          ),
        ),
      ),
    );
  }
}
