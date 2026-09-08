class Session {
  final String sessionId;
  final String startTime;
  final String endTime;
  final String plateNo;
  final String stationId;
  final String unitId;

  Session({
    required this.sessionId,
    required this.startTime,
    required this.endTime,
    required this.plateNo,
    required this.stationId,
    required this.unitId,
  });

  factory Session.fromJson(Map<String, dynamic> json) {
    return Session(
      sessionId: json['SESSION_ID']?.toString() ?? '',
      startTime: json['START_TIME'] ?? '',
      endTime: json['END_TIME'] ?? '',
      plateNo: json['PLATE_NO'] ?? '',
      stationId: json['STATION_ID'] ?? '',
      unitId: json['UNIT_ID'] ?? '',
    );
  }
}
