import 'package:flutter/material.dart';
import '../services/cart_helper.dart';
import 'home_tab.dart';
import 'search_tab.dart';
import 'cart_tab.dart';
import 'profile_tab.dart';

class MainScreen extends StatefulWidget {
  const MainScreen({super.key});

  @override
  State<MainScreen> createState() => _MainScreenState();
}

class _MainScreenState extends State<MainScreen> {
  int _currentIndex = 0;

  final List<Widget> _tabs = [
    const HomeTab(),
    const SearchTab(),
    const CartTab(),
    const ProfileTab(),
  ];

  void _onTabTapped(int index) {
    setState(() {
      _currentIndex = index;
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFF0B0F19),
      body: IndexedStack(
        index: _currentIndex,
        children: _tabs,
      ),
      bottomNavigationBar: BottomNavigationBar(
        currentIndex: _currentIndex,
        onTap: _onTabTapped,
        type: BottomNavigationBarType.fixed,
        backgroundColor: const Color(0xFF161E2F),
        selectedItemColor: const Color(0xFF6366F1),
        unselectedItemColor: Colors.grey,
        selectedLabelStyle: const TextStyle(fontWeight: FontWeight.bold, fontSize: 11),
        unselectedLabelStyle: const TextStyle(fontSize: 11),
        items: [
          const BottomNavigationBarItem(
            icon: Icon(Icons.home_outlined),
            activeIcon: Icon(Icons.home, color: Color(0xFF6366F1)),
            label: 'Home',
          ),
          const BottomNavigationBarItem(
            icon: Icon(Icons.search),
            activeIcon: Icon(Icons.search, color: Color(0xFF6366F1)),
            label: 'Search',
          ),
          BottomNavigationBarItem(
            icon: ValueListenableBuilder<List<CartItem>>(
              valueListenable: CartHelper().items,
              builder: (context, items, child) {
                return Badge(
                  label: Text('${items.length}'),
                  isLabelVisible: items.isNotEmpty,
                  backgroundColor: const Color(0xFFEC4899),
                  child: const Icon(Icons.shopping_cart_outlined),
                );
              },
            ),
            activeIcon: ValueListenableBuilder<List<CartItem>>(
              valueListenable: CartHelper().items,
              builder: (context, items, child) {
                return Badge(
                  label: Text('${items.length}'),
                  isLabelVisible: items.isNotEmpty,
                  backgroundColor: const Color(0xFFEC4899),
                  child: const Icon(Icons.shopping_cart, color: Color(0xFF6366F1)),
                );
              },
            ),
            label: 'Cart',
          ),
          const BottomNavigationBarItem(
            icon: Icon(Icons.person_outline),
            activeIcon: Icon(Icons.person, color: Color(0xFF6366F1)),
            label: 'Profile',
          ),
        ],
      ),
    );
  }
}
