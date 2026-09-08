import 'package:flutter/material.dart';
import '../models/station.dart';
import '../models/unit.dart';
import '../services/api_service.dart';
import 'add_unit_screen.dart';

class StationDetailsScreen extends StatefulWidget {
  final Station station;

  StationDetailsScreen({required this.station});

  @override
  _StationDetailsScreenState createState() => _StationDetailsScreenState();
}

class _StationDetailsScreenState extends State<StationDetailsScreen> {
  late Future<List<Unit>> _unitsFuture;

  @override
  void initState() {
    super.initState();
    _loadUnits();
  }

  void _loadUnits() {
    setState(() {
      _unitsFuture = ApiService.getUnits();
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('Station: ${widget.station.stationId}')),
      body: Column(
        children: [
          // Station Details Card
          Card(
            margin: EdgeInsets.all(16),
            child: Padding(
              padding: EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text('Location: ${widget.station.location}', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                  SizedBox(height: 8),
                  Text('Status: ${widget.station.status}', style: TextStyle(fontSize: 16, color: widget.station.status == 'Active' ? Colors.green : Colors.red)),
                ],
              ),
            ),
          ),
          
          Padding(
            padding: EdgeInsets.symmetric(horizontal: 16, vertical: 8),
            child: Align(
              alignment: Alignment.centerLeft,
              child: Text('Charger Units at this Station:', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            ),
          ),

          Expanded(
            child: FutureBuilder<List<Unit>>(
              future: _unitsFuture,
              builder: (context, snapshot) {
                if (snapshot.connectionState == ConnectionState.waiting) return Center(child: CircularProgressIndicator());
                if (snapshot.hasError) return Center(child: Text('Error loading units'));
                
                final stationUnits = snapshot.data?.where((u) => u.stationId == widget.station.stationId).toList() ?? [];

                if (stationUnits.isEmpty) return Center(child: Text('No units found at this station.'));

                return ListView.builder(
                  itemCount: stationUnits.length,
                  itemBuilder: (context, index) {
                    final unit = stationUnits[index];
                    return Dismissible(
                      key: Key(unit.unitId),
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
                            title: Text("Confirm Delete"),
                            content: Text("Delete this charger unit?"),
                            actions: [
                              TextButton(onPressed: () => Navigator.pop(context, false), child: Text("CANCEL")),
                              TextButton(onPressed: () => Navigator.pop(context, true), child: Text("DELETE")),
                            ],
                          ),
                        );
                      },
                      onDismissed: (direction) async {
                        await ApiService.deleteUnit(unit.unitId);
                      },
                      child: Card(
                        margin: EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                        child: ListTile(
                          leading: Icon(Icons.electrical_services, color: unit.unitStatus == 'Available' ? Colors.green : Colors.red),
                          title: Text('Unit: ${unit.unitId} (${unit.connectorType})'),
                          subtitle: Text('Output: ${unit.powerOutput} kW | Rate: \$${unit.unitRate}/kWh'),
                          trailing: Text(unit.unitStatus),
                        ),
                      ),
                    );
                  },
                );
              },
            ),
          ),
        ],
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () async {
          final result = await Navigator.push(
            context,
            MaterialPageRoute(builder: (context) => AddUnitScreen(preselectedStationId: widget.station.stationId)),
          );
          if (result == true) _loadUnits();
        },
        child: Icon(Icons.add),
        tooltip: 'Add Unit to this Station',
      ),
    );
  }
}
