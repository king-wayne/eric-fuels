import 'package:flutter/material.dart';
import 'screens/login_screen.dart';

void main() {
  runApp(const EricFuelsApp());
}

class EricFuelsApp extends StatelessWidget {
  const EricFuelsApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Eric Fuels ERP',
      theme: ThemeData(primarySwatch: Colors.green),
      home: const LoginScreen(),
    );
  }
}
