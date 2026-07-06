import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:shared_preferences/shared_preferences.dart';

class CartItem {
  final int id;
  final String name;
  final double price;
  final String imageUrl;
  int quantity;
  final int stock;

  CartItem({
    required this.id,
    required this.name,
    required this.price,
    required this.imageUrl,
    required this.quantity,
    required this.stock,
  });

  Map<String, dynamic> toJson() => {
        'id': id,
        'name': name,
        'price': price,
        'imageUrl': imageUrl,
        'quantity': quantity,
        'stock': stock,
      };

  factory CartItem.fromJson(Map<String, dynamic> json) => CartItem(
        id: json['id'] as int,
        name: json['name'] as String,
        price: (json['price'] as num).toDouble(),
        imageUrl: json['imageUrl'] as String,
        quantity: json['quantity'] as int,
        stock: json['stock'] as int,
      );
}

class CartHelper {
  static final CartHelper _instance = CartHelper._internal();
  factory CartHelper() => _instance;
  CartHelper._internal();

  static const String _cartKey = 'cart_items';

  final ValueNotifier<List<CartItem>> items = ValueNotifier<List<CartItem>>([]);

  /// Panggil saat app pertama kali buka (di main.dart atau splash screen)
  Future<void> init() async {
    final prefs = await SharedPreferences.getInstance();
    final raw = prefs.getString(_cartKey);
    if (raw != null) {
      try {
        final List<dynamic> decoded = jsonDecode(raw);
        items.value = decoded.map((e) => CartItem.fromJson(e)).toList();
      } catch (_) {
        await prefs.remove(_cartKey);
      }
    }
  }

  Future<void> _saveToPrefs() async {
    final prefs = await SharedPreferences.getInstance();
    final encoded = jsonEncode(items.value.map((e) => e.toJson()).toList());
    await prefs.setString(_cartKey, encoded);
  }

  void addToCart(Map<String, dynamic> product, int quantity) {
    final list = List<CartItem>.from(items.value);
    final id = product['id'] as int;
    final index = list.indexWhere((item) => item.id == id);

    if (index >= 0) {
      list[index].quantity += quantity;
      if (list[index].quantity > list[index].stock) {
        list[index].quantity = list[index].stock;
      }
    } else {
      list.add(CartItem(
        id: id,
        name: product['name'] as String,
        price: (product['price'] as num).toDouble(),
        imageUrl: product['image_url'] as String,
        quantity: quantity,
        stock: product['stock'] as int,
      ));
    }
    items.value = list;
    _saveToPrefs();
  }

  void updateQuantity(int productId, int quantity) {
    final list = List<CartItem>.from(items.value);
    final index = list.indexWhere((item) => item.id == productId);
    if (index >= 0) {
      if (quantity <= 0) {
        list.removeAt(index);
      } else {
        list[index].quantity = quantity;
        if (list[index].quantity > list[index].stock) {
          list[index].quantity = list[index].stock;
        }
      }
      items.value = list;
      _saveToPrefs();
    }
  }

  void removeFromCart(int productId) {
    final list = List<CartItem>.from(items.value);
    list.removeWhere((item) => item.id == productId);
    items.value = list;
    _saveToPrefs();
  }

  void clearCart() {
    items.value = [];
    _saveToPrefs();
  }

  double get totalPrice {
    return items.value.fold(0.0, (sum, item) => sum + (item.price * item.quantity));
  }
}
