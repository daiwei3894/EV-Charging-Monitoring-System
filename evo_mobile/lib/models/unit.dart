class Unit {
  final String unitId;
  final String stationId;
  final String connectorType;
  final String powerOutput;
  final String unitRate;
  final String unitStatus;

  Unit({
    required this.unitId,
    required this.stationId,
    required this.connectorType,
    required this.powerOutput,
    required this.unitRate,
    required this.unitStatus,
  });

  factory Unit.fromJson(Map<String, dynamic> json) {
    return Unit(
      unitId: json['UNIT_ID']?.toString() ?? '',
      stationId: json['STATION_ID']?.toString() ?? '',
      connectorType: json['CONNECTOR_TYPE'] ?? '',
      powerOutput: json['POWER_OUTPUT']?.toString() ?? '',
      unitRate: json['UNIT_RATE']?.toString() ?? '',
      unitStatus: json['UNIT_STATUS'] ?? '',
    );
  }
}
