import 'package:flutter/material.dart';
import '../models/product.dart';
import '../models/sale.dart';
import '../services/api_service.dart';

class TransactionsScreen extends StatefulWidget {
  const TransactionsScreen({super.key});

  @override
  State<TransactionsScreen> createState() => _TransactionsScreenState();
}

class _TransactionsScreenState extends State<TransactionsScreen> {
  final ApiService _apiService = ApiService();
  List<Sale> _sales = [];
  List<Product> _products = [];
  bool _isLoading = true;
  List<Map<String, dynamic>> _cartItems = [];

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() => _isLoading = true);
    try {
      final sales = await _apiService.getSales();
      final products = await _apiService.getProducts();
      setState(() {
        _sales = sales;
        _products = products;
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Error loading data: $e')),
      );
    }
  }

  void _addToCart(Product product) {
    final existingIndex = _cartItems.indexWhere((item) => item['product_id'] == product.id);
    if (existingIndex >= 0) {
      setState(() {
        _cartItems[existingIndex]['quantity']++;
      });
    } else {
      setState(() {
        _cartItems.add({
          'product_id': product.id,
          'quantity': 1,
        });
      });
    }
  }

  double _calculateTotal() {
    double total = 0;
    for (var item in _cartItems) {
      final product = _products.firstWhere((p) => p.id == item['product_id']);
      total += product.price * item['quantity'];
    }
    return total;
  }

  Future<void> _createSale() async {
    if (_cartItems.isEmpty) return;

    try {
      await _apiService.createSale(_cartItems);
      setState(() => _cartItems.clear());
      _loadData();
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Sale created successfully')),
      );
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Error creating sale: $e')),
      );
    }
  }

  void _showProductSelectionDialog() {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Select Products'),
        content: SizedBox(
          width: double.maxFinite,
          child: ListView.builder(
            shrinkWrap: true,
            itemCount: _products.length,
            itemBuilder: (context, index) {
              final product = _products[index];
              return ListTile(
                title: Text(product.name),
                subtitle: Text('Price: Rp ${product.price.toStringAsFixed(2)}\nStock: ${product.stock}'),
                trailing: IconButton(
                  icon: const Icon(Icons.add),
                  onPressed: product.stock > 0 ? () {
                    _addToCart(product);
                    Navigator.pop(context);
                  } : null,
                ),
              );
            },
          ),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('Close'),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : Column(
              children: [
                // Cart Section
                if (_cartItems.isNotEmpty)
                  Card(
                    margin: const EdgeInsets.all(16.0),
                    child: Padding(
                      padding: const EdgeInsets.all(16.0),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Text(
                            'Current Transaction',
                            style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                          ),
                          const SizedBox(height: 8),
                          ..._cartItems.map((item) {
                            final product = _products.firstWhere((p) => p.id == item['product_id']);
                            return ListTile(
                              title: Text(product.name),
                              subtitle: Text('Quantity: ${item['quantity']}'),
                              trailing: Text('Rp ${(product.price * item['quantity']).toStringAsFixed(2)}'),
                            );
                          }),
                          const Divider(),
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              const Text(
                                'Total:',
                                style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                              ),
                              Text(
                                'Rp ${_calculateTotal().toStringAsFixed(2)}',
                                style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                              ),
                            ],
                          ),
                          const SizedBox(height: 8),
                          ElevatedButton(
                            onPressed: _createSale,
                            child: const Text('Complete Sale'),
                          ),
                        ],
                      ),
                    ),
                  ),

                // Sales History
                Expanded(
                  child: RefreshIndicator(
                    onRefresh: _loadData,
                    child: ListView.builder(
                      padding: const EdgeInsets.all(16.0),
                      itemCount: _sales.length,
                      itemBuilder: (context, index) {
                        final sale = _sales[index];
                        return Card(
                          child: ExpansionTile(
                            title: Text('Sale #${sale.id}'),
                            subtitle: Text('Total: Rp ${sale.total.toStringAsFixed(2)}'),
                            trailing: Text(sale.createdAt),
                            children: sale.saleItems?.map((item) => ListTile(
                              title: Text(item.product?.name ?? 'Unknown Product'),
                              subtitle: Text('Quantity: ${item.quantity}'),
                              trailing: Text('Rp ${item.price.toStringAsFixed(2)}'),
                            )).toList() ?? [],
                          ),
                        );
                      },
                    ),
                  ),
                ),
              ],
            ),
      floatingActionButton: FloatingActionButton(
        onPressed: _showProductSelectionDialog,
        child: const Icon(Icons.add_shopping_cart),
      ),
    );
  }
}