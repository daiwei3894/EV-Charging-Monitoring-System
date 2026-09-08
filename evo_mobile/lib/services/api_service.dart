import 'dart:convert';
import 'package:http/http.dart' as http;
import '../models/user.dart';
import '../models/vehicle.dart';
import '../models/station.dart';
import '../models/issue.dart';
import '../models/session.dart';
import '../models/unit.dart';

class ApiService {
  static const String baseUrl = 'http://localhost/evo/api';

  static Future<User?> login(String username, String password) async {
    try {
      final response = await http.post(
        Uri.parse('$baseUrl/login.php'),
        body: {'username': username, 'password': password},
      );
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['status'] == 'success') return User.fromJson(data['user']);
      }
    } catch (e) {
      print("Login error: $e");
    }
    return null;
  }

  static Future<List<Vehicle>> getVehicles() async {
    try {
      final response = await http.get(Uri.parse('$baseUrl/get_vehicles.php'));
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['status'] == 'success') return (data['data'] as List).map((j) => Vehicle.fromJson(j)).toList();
      }
    } catch (e) {
      print("Get vehicles error: $e");
    }
    return [];
  }

  static Future<List<Station>> getStations() async {
    try {
      final response = await http.get(Uri.parse('$baseUrl/get_stations.php'));
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['status'] == 'success') return (data['data'] as List).map((j) => Station.fromJson(j)).toList();
      }
    } catch (e) {
      print("Get stations error: $e");
    }
    return [];
  }

  static Future<List<Unit>> getUnits() async {
    try {
      final response = await http.get(Uri.parse('$baseUrl/get_units.php'));
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['status'] == 'success') return (data['data'] as List).map((j) => Unit.fromJson(j)).toList();
      }
    } catch (e) {
      print("Get units error: $e");
    }
    return [];
  }

  static Future<List<Issue>> getIssues() async {
    try {
      final response = await http.get(Uri.parse('$baseUrl/get_issues.php'));
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['status'] == 'success') return (data['data'] as List).map((j) => Issue.fromJson(j)).toList();
      }
    } catch (e) {
      print("Get issues error: $e");
    }
    return [];
  }

  static Future<List<Session>> getSessions() async {
    try {
      final response = await http.get(Uri.parse('$baseUrl/get_sessions.php'));
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['status'] == 'success') return (data['data'] as List).map((j) => Session.fromJson(j)).toList();
      }
    } catch (e) {
      print("Get sessions error: $e");
    }
    return [];
  }

  static Future<Map<String, dynamic>> getAnalytics() async {
    try {
      final response = await http.get(Uri.parse('$baseUrl/get_analytics.php'));
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['status'] == 'success') return data['data'];
      }
    } catch (e) {
      print("Get analytics error: $e");
    }
    return {};
  }

  static Future<bool> addVehicle(Map<String, String> data) async {
    try {
      final response = await http.post(Uri.parse('$baseUrl/add_vehicle.php'), body: data);
      if (response.statusCode == 201) return true;
    } catch (e) {}
    return false;
  }

  static Future<bool> addIssue(Map<String, String> data) async {
    try {
      final response = await http.post(Uri.parse('$baseUrl/add_issue.php'), body: data);
      if (response.statusCode == 201) return true;
    } catch (e) {}
    return false;
  }

  static Future<bool> addSession(Map<String, String> data) async {
    try {
      final response = await http.post(Uri.parse('$baseUrl/add_session.php'), body: data);
      if (response.statusCode == 201) return true;
    } catch (e) {}
    return false;
  }

  static Future<bool> addStation(Map<String, String> data) async {
    try {
      final response = await http.post(Uri.parse('$baseUrl/add_station.php'), body: data);
      if (response.statusCode == 201) return true;
    } catch (e) {}
    return false;
  }

  static Future<bool> addUnit(Map<String, String> data) async {
    try {
      final response = await http.post(Uri.parse('$baseUrl/add_unit.php'), body: data);
      if (response.statusCode == 201) return true;
    } catch (e) {}
    return false;
  }

  // DELETE METHODS
  static Future<bool> deleteVehicle(String plateNo) async {
    try {
      final response = await http.post(Uri.parse('$baseUrl/delete_vehicle.php'), body: {'plate_no': plateNo});
      if (response.statusCode == 200) return true;
    } catch (e) {}
    return false;
  }

  static Future<bool> deleteStation(String stationId) async {
    try {
      final response = await http.post(Uri.parse('$baseUrl/delete_station.php'), body: {'station_id': stationId});
      if (response.statusCode == 200) return true;
    } catch (e) {}
    return false;
  }

  static Future<bool> deleteUnit(String unitId) async {
    try {
      final response = await http.post(Uri.parse('$baseUrl/delete_unit.php'), body: {'unit_id': unitId});
      if (response.statusCode == 200) return true;
    } catch (e) {}
    return false;
  }

  static Future<bool> deleteIssue(String issueId) async {
    try {
      final response = await http.post(Uri.parse('$baseUrl/delete_issue.php'), body: {'issue_id': issueId});
      if (response.statusCode == 200) return true;
    } catch (e) {}
    return false;
  }

  static Future<bool> deleteSession(String sessionId) async {
    try {
      final response = await http.post(Uri.parse('$baseUrl/delete_session.php'), body: {'session_id': sessionId});
      if (response.statusCode == 200) return true;
    } catch (e) {}
    return false;
  }

  // UPDATE METHODS
  static Future<bool> updateVehicle(Map<String, String> data) async {
    try {
      final response = await http.post(Uri.parse('$baseUrl/update_vehicle.php'), body: data);
      if (response.statusCode == 200) return true;
    } catch (e) {}
    return false;
  }

  static Future<bool> updateIssue(String issueId, String status, String unitId) async {
    try {
      final response = await http.post(Uri.parse('$baseUrl/update_issue.php'), body: {
        'issue_id': issueId,
        'status': status,
        'unit_id': unitId
      });
      if (response.statusCode == 200) return true;
    } catch (e) {}
    return false;
  }
}
