import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

class ApiService {
  // NOTE: '10.0.2.2' is the IP address pointing to your host machine's localhost from the Android Emulator.
  // If running on a physical device, change this to your computer's local IP address (e.g., '192.168.1.100').
  // If running on iOS simulator or Web, you can use 'localhost' or '127.0.0.1'.
  static const String baseUrl = 'http://127.0.0.1:8000/api';
  static const Duration _defaultTimeout = Duration(seconds: 10);
  static const Duration _orderTimeout = Duration(seconds: 15);

  static Future<Map<String, String>> _getHeaders() async {
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString('access_token');

    return {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      if (token != null) 'Authorization': 'Bearer $token',
    };
  }

  // --- AUTH ENDPOINTS ---

  static Future<Map<String, dynamic>> login(
    String email,
    String password,
  ) async {
    try {
      final response = await http
          .post(
            Uri.parse('$baseUrl/login'),
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
            },
            body: jsonEncode({'email': email, 'password': password}),
          )
          .timeout(_defaultTimeout);
      return jsonDecode(response.body);
    } catch (e) {
      return {'status': 'error', 'message': 'Gagal terhubung ke server: $e'};
    }
  }

  static Future<Map<String, dynamic>> register(
    String name,
    String email,
    String password,
  ) async {
    try {
      final response = await http
          .post(
            Uri.parse('$baseUrl/register'),
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
            },
            body: jsonEncode({
              'name': name,
              'email': email,
              'password': password,
            }),
          )
          .timeout(_defaultTimeout);
      return jsonDecode(response.body);
    } catch (e) {
      return {'status': 'error', 'message': 'Gagal terhubung ke server: $e'};
    }
  }

  static Future<Map<String, dynamic>> logout() async {
    final prefs = await SharedPreferences.getInstance();

    try {
      final headers = await _getHeaders();
      final response = await http
          .post(Uri.parse('$baseUrl/logout'), headers: headers)
          .timeout(_defaultTimeout);

      await prefs.remove('access_token');
      await prefs.remove('user_name');
      await prefs.remove('user_email');

      return jsonDecode(response.body);
    } catch (e) {
      await prefs.remove('access_token');
      await prefs.remove('user_name');
      await prefs.remove('user_email');

      return {'status': 'error', 'message': 'Gagal melakukan logout: $e'};
    }
  }

  static Future<Map<String, dynamic>> getUserProfile() async {
    try {
      final headers = await _getHeaders();
      final response = await http
          .get(Uri.parse('$baseUrl/user'), headers: headers)
          .timeout(_defaultTimeout);
      return jsonDecode(response.body);
    } catch (e) {
      return {'status': 'error', 'message': 'Gagal memuat profil: $e'};
    }
  }

  // --- STORE ENDPOINTS ---

  static Future<List<dynamic>> getCategories() async {
    try {
      final response = await http
          .get(
            Uri.parse('$baseUrl/categories'),
            headers: {'Accept': 'application/json'},
          )
          .timeout(_defaultTimeout);
      final data = jsonDecode(response.body);
      if (data['status'] == 'success') {
        return data['data'];
      }
      return [];
    } catch (e) {
      debugPrint('Error getCategories: $e');
      return [];
    }
  }

  static Future<List<dynamic>> getProducts({
    String? search,
    int? categoryId,
  }) async {
    try {
      String url = '$baseUrl/products?';
      if (search != null && search.isNotEmpty) {
        url += 'search=${Uri.encodeComponent(search)}&';
      }
      if (categoryId != null) {
        url += 'category_id=$categoryId&';
      }

      final response = await http
          .get(Uri.parse(url), headers: {'Accept': 'application/json'})
          .timeout(_defaultTimeout);
      final data = jsonDecode(response.body);
      if (data['status'] == 'success') {
        return data['data'];
      }
      return [];
    } catch (e) {
      debugPrint('Error getProducts: $e');
      return [];
    }
  }

  static Future<Map<String, dynamic>> getProductDetail(int id) async {
    try {
      final response = await http
          .get(
            Uri.parse('$baseUrl/products/$id'),
            headers: {'Accept': 'application/json'},
          )
          .timeout(_defaultTimeout);
      return jsonDecode(response.body);
    } catch (e) {
      return {'status': 'error', 'message': 'Gagal memuat detail produk: $e'};
    }
  }

  // --- ORDERS ENDPOINTS ---

  static Future<List<dynamic>> getOrders() async {
    try {
      final headers = await _getHeaders();
      final response = await http
          .get(Uri.parse('$baseUrl/orders'), headers: headers)
          .timeout(_defaultTimeout);
      final data = jsonDecode(response.body);
      if (data['status'] == 'success') {
        return data['data'];
      }
      return [];
    } catch (e) {
      debugPrint('Error getOrders: $e');
      return [];
    }
  }

  static Future<Map<String, dynamic>> placeOrder(
    String address,
    String paymentMethod,
    List<Map<String, dynamic>> items,
  ) async {
    try {
      final headers = await _getHeaders();
      final response = await http
          .post(
            Uri.parse('$baseUrl/orders'),
            headers: headers,
            body: jsonEncode({
              'shipping_address': address,
              'payment_method': paymentMethod,
              'items': items,
            }),
          )
          .timeout(_orderTimeout);
      return jsonDecode(response.body);
    } catch (e) {
      return {'status': 'error', 'message': 'Gagal mengirim pesanan: $e'};
    }
  }

  static Future<Map<String, dynamic>> getOrderDetail(int orderId) async {
    try {
      final headers = await _getHeaders();
      final response = await http
          .get(Uri.parse('$baseUrl/orders/$orderId'), headers: headers)
          .timeout(_defaultTimeout);
      return jsonDecode(response.body);
    } catch (e) {
      return {'status': 'error', 'message': 'Gagal memuat detail pesanan: $e'};
    }
  }

  static Future<Map<String, dynamic>> cancelOrder(int orderId) async {
    try {
      final headers = await _getHeaders();
      final response = await http
          .patch(Uri.parse('$baseUrl/orders/$orderId/cancel'), headers: headers)
          .timeout(_defaultTimeout);
      return jsonDecode(response.body);
    } catch (e) {
      return {'status': 'error', 'message': 'Gagal membatalkan pesanan: $e'};
    }
  }
}
