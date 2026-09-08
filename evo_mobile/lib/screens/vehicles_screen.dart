import 'package:flutter/material.dart';
import '../models/vehicle.dart';
import '../services/api_service.dart';
import 'add_vehicle_screen.dart';
import 'edit_vehicle_screen.dart';

class VehiclesScreen extends StatefulWidget {
  @override
  _VehiclesScreenState createState() => _VehiclesScreenState();
}

class _VehiclesScreenState extends State<VehiclesScreen> {
  late Future<List<Vehicle>> _vehiclesFuture;

  @override
  void initState() {
    super.initState();
    _loadVehicles();
  }

  void _loadVehicles() {
    setState(() {
      _vehiclesFuture = ApiService.getVehicles();
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('Registered Vehicles')),
      body: FutureBuilder<List<Vehicle>>(
        future: _vehiclesFuture,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) return Center(child: CircularProgressIndicator());
          if (snapshot.hasError) return Center(child: Text('Error loading vehicles'));
          if (!snapshot.hasData || snapshot.data!.isEmpty) return Center(child: Text('No vehicles found'));

          final vehicles = snapshot.data!;
          return ListView.builder(
            itemCount: vehicles.length,
            itemBuilder: (context, index) {
              final vehicle = vehicles[index];
              return Dismissible(
                key: Key(vehicle.plateNo),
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
                    builder: (BuildContext context) {
                      return AlertDialog(
                        title: const Text("Confirm"),
                        content: const Text("Are you sure you wish to delete this vehicle?"),
                        actions: [
                          TextButton(onPressed: () => Navigator.of(context).pop(false), child: const Text("CANCEL")),
                          TextButton(onPressed: () => Navigator.of(context).pop(true), child: const Text("DELETE")),
                        ],
                      );
                    },
                  );
                },
                onDismissed: (direction) async {
                  await ApiService.deleteVehicle(vehicle.plateNo);
                  ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('${vehicle.plateNo} deleted')));
                },
                child: Card(
                  margin: EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    leading: CircleAvatar(child: Icon(Icons.directions_car)),
                    title: Text(vehicle.plateNo, style: TextStyle(fontWeight: FontWeight.bold)),
                    subtitle: Text('${vehicle.brand} ${vehicle.model}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Text('${vehicle.batteryCapacity} kWh'),
                        IconButton(
                          icon: Icon(Icons.edit, color: Colors.blue),
                          onPressed: () async {
                            final result = await Navigator.push(context, MaterialPageRoute(builder: (context) => EditVehicleScreen(vehicle: vehicle)));
                            if (result == true) _loadVehicles();
                          },
                        ),
                      ],
                    ),
                  ),
                ),
              );
            },
          );
        },
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () async {
          final result = await Navigator.push(context, MaterialPageRoute(builder: (context) => AddVehicleScreen()));
          if (result == true) _loadVehicles();
        },
        child: Icon(Icons.add),
      ),
    );
  }
}
