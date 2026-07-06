import 'package:flutter/material.dart';
import 'screens/splash_screen.dart';
import 'services/cart_helper.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  await CartHelper().init(); // Load cart dari penyimpanan lokal
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Toko Online',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(
          seedColor: const Color(0xFF6366F1),
          brightness: Brightness.dark,
        ),
        useMaterial3: true,
      ),
      home: const SplashScreen(),
    );
  }
}
