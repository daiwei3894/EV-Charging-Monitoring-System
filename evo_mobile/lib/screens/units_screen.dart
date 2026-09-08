import 'package:flutter/material.dart';
import '../models/unit.dart';
import '../services/api_service.dart';
import 'add_unit_screen.dart';

class UnitsScreen extends StatefulWidget {
  @override
  _UnitsScreenState createState() => _UnitsScreenState();
}

class _UnitsScreenState extends State<UnitsScreen> {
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
      appBar: AppBar(title: Text('Charger Units')),
      body: FutureBuilder<List<Unit>>(
        future: _unitsFuture,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) return Center(child: CircularProgressIndicator());
          if (snapshot.hasError) return Center(child: Text('Error loading units'));
          if (!snapshot.hasData || snapshot.data!.isEmpty) return Center(child: Text('No units found'));

          final units = snapshot.data!;
          return ListView.builder(
            itemCount: units.length,
            itemBuilder: (context, index) {
              final unit = units[index];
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
                    subtitle: Text('Station: ${unit.stationId}\nOutput: ${unit.powerOutput} kW | Rate: \$${unit.unitRate}/kWh'),
                    trailing: Text(unit.unitStatus),
                    isThreeLine: true,
                  ),
                ),
              );
            },
          );
        },
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () async {
          final result = await Navigator.push(context, MaterialPageRoute(builder: (context) => AddUnitScreen()));
          if (result == true) _loadUnits();
        },
        child: Icon(Icons.add),
        tooltip: 'Add Unit',
      ),
    );
  }
}
