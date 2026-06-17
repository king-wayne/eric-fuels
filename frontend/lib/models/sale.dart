class Sale {
  final int id;
  final int stationId;
  final int fuelProductId;
  final double liters;
  final double totalAmount;
  final String paymentMethod;

  Sale({
    required this.id,
    required this.stationId,
    required this.fuelProductId,
    required this.liters,
    required this.totalAmount,
    required this.paymentMethod,
  });

  factory Sale.fromJson(Map<String, dynamic> json) {
    return Sale(
      id: json['id'],
      stationId: json['station_id'],
      fuelProductId: json['fuel_product_id'],
      liters: (json['liters'] as num).toDouble(),
      totalAmount: (json['total_amount'] as num).toDouble(),
      paymentMethod: json['payment_method'],
    );
  }
}
