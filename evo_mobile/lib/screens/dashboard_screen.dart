import 'package:flutter/material.dart';
import '../models/user.dart';
import '../services/api_service.dart';
import 'vehicles_screen.dart';
import 'stations_screen.dart';
import 'units_screen.dart';
import 'issues_screen.dart';
import 'sessions_screen.dart';

class DashboardScreen extends StatefulWidget {
  final User user;

  DashboardScreen({required this.user});

  @override
  _DashboardScreenState createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  late Future<Map<String, dynamic>> _analyticsFuture;

  @override
  void initState() {
    super.initState();
    _loadAnalytics();
  }

  void _loadAnalytics() {
    setState(() {
      _analyticsFuture = ApiService.getAnalytics();
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('EVO Dashboard'),
        actions: [
          IconButton(
            icon: Icon(Icons.refresh),
            onPressed: _loadAnalytics,
          )
        ],
      ),
      drawer: Drawer(
        child: ListView(
          padding: EdgeInsets.zero,
          children: [
            DrawerHeader(
              decoration: BoxDecoration(
                color: Color(0xFF6366F1),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                mainAxisAlignment: MainAxisAlignment.end,
                children: [
                  CircleAvatar(
                    backgroundColor: Colors.white,
                    radius: 30,
                    child: Icon(Icons.person, size: 40, color: Color(0xFF6366F1)),
                  ),
                  SizedBox(height: 10),
                  Text(widget.user.name, style: TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.bold)),
                  Text(widget.user.role, style: TextStyle(color: Colors.white70)),
                ],
              ),
            ),
            _buildDrawerItem(context, 'Vehicles Management', Icons.directions_car, () {
              Navigator.pop(context);
              Navigator.push(context, MaterialPageRoute(builder: (context) => VehiclesScreen())).then((_) => _loadAnalytics());
            }),
            _buildDrawerItem(context, 'Stations Management', Icons.ev_station, () {
              Navigator.pop(context);
              Navigator.push(context, MaterialPageRoute(builder: (context) => StationsScreen())).then((_) => _loadAnalytics());
            }),
            _buildDrawerItem(context, 'Units Management', Icons.electrical_services, () {
              Navigator.pop(context);
              Navigator.push(context, MaterialPageRoute(builder: (context) => UnitsScreen())).then((_) => _loadAnalytics());
            }),
            _buildDrawerItem(context, 'Issues Management', Icons.warning, () {
              Navigator.pop(context);
              Navigator.push(context, MaterialPageRoute(builder: (context) => IssuesScreen())).then((_) => _loadAnalytics());
            }),
            _buildDrawerItem(context, 'Sessions Management', Icons.history, () {
              Navigator.pop(context);
              Navigator.push(context, MaterialPageRoute(builder: (context) => SessionsScreen())).then((_) => _loadAnalytics());
            }),
            Divider(),
            _buildDrawerItem(context, 'Logout', Icons.logout, () {
              Navigator.pop(context); // close drawer
              Navigator.pop(context); // close dashboard back to login
            }),
          ],
        ),
      ),
      body: FutureBuilder<Map<String, dynamic>>(
        future: _analyticsFuture,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) return Center(child: CircularProgressIndicator());
          if (snapshot.hasError) return Center(child: Text('Error loading analytics'));
          
          final data = snapshot.data ?? {};
          
          return Padding(
            padding: const EdgeInsets.all(16.0),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('System Overview', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold, color: Colors.white)),
                SizedBox(height: 20),
                Expanded(
                  child: GridView.count(
                    crossAxisCount: 2,
                    crossAxisSpacing: 16,
                    mainAxisSpacing: 16,
                    children: [
                      _buildAnalyticCard('Total Vehicles', data['total_vehicles']?.toString() ?? '0', Icons.directions_car, Colors.blue),
                      _buildAnalyticCard('Total Stations', data['total_stations']?.toString() ?? '0', Icons.ev_station, Colors.green),
                      _buildAnalyticCard('Charger Units', data['total_units']?.toString() ?? '0', Icons.electrical_services, Colors.purple),
                      _buildAnalyticCard('Open Issues', data['open_issues']?.toString() ?? '0', Icons.warning, Colors.red),
                    ],
                  ),
                ),
              ],
            ),
          );
        },
      ),
    );
  }

  Widget _buildDrawerItem(BuildContext context, String title, IconData icon, VoidCallback onTap) {
    return ListTile(
      leading: Icon(icon, color: Colors.white70),
      title: Text(title, style: TextStyle(fontSize: 16, color: Colors.white)),
      onTap: onTap,
    );
  }

  Widget _buildAnalyticCard(String title, String value, IconData icon, Color color) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(icon, size: 40, color: color),
            SizedBox(height: 10),
            Text(value, style: TextStyle(fontSize: 32, fontWeight: FontWeight.bold, color: Colors.white)),
            SizedBox(height: 5),
            Text(title, textAlign: TextAlign.center, style: TextStyle(fontSize: 14, color: Colors.grey)),
          ],
        ),
      ),
    );
  }
}
