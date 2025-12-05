import 'sale_item.dart';
import 'user.dart';

class Sale {
  final int id;
  final int userId;
  final double total;
  final String createdAt;
  final User? user;
  final List<SaleItem>? saleItems;

  Sale({
    required this.id,
    required this.userId,
    required this.total,
    required this.createdAt,
    this.user,
    this.saleItems,
  });

  factory Sale.fromJson(Map<String, dynamic> json) {
    return Sale(
      id: json['id'],
      userId: json['user_id'],
      total: double.parse(json['total'].toString()),
      createdAt: json['created_at'],
      user: json['user'] != null ? User.fromJson(json['user']) : null,
      saleItems: json['sale_items'] != null
          ? (json['sale_items'] as List).map((item) => SaleItem.fromJson(item)).toList()
          : null,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'user_id': userId,
      'total': total,
      'created_at': createdAt,
    };
  }
}