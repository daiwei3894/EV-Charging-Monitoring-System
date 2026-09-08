import 'package:flutter/material.dart';
import '../models/station.dart';
import '../services/api_service.dart';
import 'add_station_screen.dart';
import 'station_details_screen.dart';

class StationsScreen extends StatefulWidget {
  @override
  _StationsScreenState createState() => _StationsScreenState();
}

class _StationsScreenState extends State<StationsScreen> {
  late Future<List<Station>> _stationsFuture;

  @override
  void initState() {
    super.initState();
    _loadStations();
  }

  void _loadStations() {
    setState(() {
      _stationsFuture = ApiService.getStations();
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('Charging Stations')),
      body: FutureBuilder<List<Station>>(
        future: _stationsFuture,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) return Center(child: CircularProgressIndicator());
          if (snapshot.hasError) return Center(child: Text('Error loading stations'));
          if (!snapshot.hasData || snapshot.data!.isEmpty) return Center(child: Text('No stations found'));

          final stations = snapshot.data!;
          return ListView.builder(
            itemCount: stations.length,
            itemBuilder: (context, index) {
              final station = stations[index];
              return Dismissible(
                key: Key(station.stationId),
                direction: DismissDirection.endToStart,
                background: Container(
                  color: Colors.red,
                  alignment: Alignment.centerRight,
                  padding: EdgeInsets.symmetric(horizontal: 20),
                  child: Icon(Icons.delete, color: Colors.white),
                ),
                confirmDismiss: (direction) async {
                  return await showDialog(
                    context: context,
                    builder: (context) => AlertDialog(
                      title: Text("WARNING"),
                      content: Text("Deleting this station will also delete ALL its Charger Units. Are you sure?"),
                      actions: [
                        TextButton(onPressed: () => Navigator.pop(context, false), child: Text("CANCEL")),
                        TextButton(onPressed: () => Navigator.pop(context, true), child: Text("DELETE", style: TextStyle(color: Colors.red))),
                      ],
                    ),
                  );
                },
                onDismissed: (direction) async {
                  await ApiService.deleteStation(station.stationId);
                },
                child: Card(
                  margin: EdgeInsets.all(8),
                  child: ListTile(
                    leading: Icon(Icons.ev_station, color: Colors.green),
                    title: Text(station.stationId),
                    subtitle: Text(station.location),
                    trailing: Icon(Icons.arrow_forward_ios, size: 16),
                    onTap: () {
                      Navigator.push(
                        context,
                        MaterialPageRoute(builder: (context) => StationDetailsScreen(station: station)),
                      );
                    },
                  ),
                ),
              );
            },
          );
        },
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () async {
          final result = await Navigator.push(context, MaterialPageRoute(builder: (context) => AddStationScreen()));
          if (result == true) _loadStations();
        },
        child: Icon(Icons.add),
        tooltip: 'Add Station',
      ),
    );
  }
}
