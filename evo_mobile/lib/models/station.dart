class Station {
  final String stationId;
  final String location;
  final String status;

  Station({
    required this.stationId,
    required this.location,
    required this.status,
  });

  factory Station.fromJson(Map<String, dynamic> json) {
    return Station(
      stationId: json['STATION_ID'] ?? '',
      location: json['LOCATION'] ?? '',
      status: json['STATUS'] ?? '',
    );
  }
}
