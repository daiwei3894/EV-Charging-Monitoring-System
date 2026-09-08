class Vehicle {
  final String plateNo;
  final String brand;
  final String model;
  final String batteryCapacity;

  Vehicle({
    required this.plateNo,
    required this.brand,
    required this.model,
    required this.batteryCapacity,
  });

  factory Vehicle.fromJson(Map<String, dynamic> json) {
    return Vehicle(
      plateNo: json['PLATE_NO'] ?? '',
      brand: json['BRAND'] ?? '',
      model: json['MODEL'] ?? '',
      batteryCapacity: json['BATTERY_CAPACITY'] ?? '',
    );
  }
}
