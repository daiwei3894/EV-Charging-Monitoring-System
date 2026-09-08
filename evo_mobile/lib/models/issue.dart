class Issue {
  final String issueId;
  final String issueDesc;
  final String priority;
  final String status;
  final String faultDate;
  final String unitId;

  Issue({
    required this.issueId,
    required this.issueDesc,
    required this.priority,
    required this.status,
    required this.faultDate,
    required this.unitId,
  });

  factory Issue.fromJson(Map<String, dynamic> json) {
    return Issue(
      issueId: json['ISSUE_ID']?.toString() ?? '',
      issueDesc: json['ISSUE_DESC'] ?? '',
      priority: json['PRIORITY'] ?? '',
      status: json['STATUS'] ?? 'Open',
      faultDate: json['FAULT_DATE'] ?? '',
      unitId: json['UNIT_ID'] ?? '',
    );
  }
}
