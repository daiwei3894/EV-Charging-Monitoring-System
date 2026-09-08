import 'package:flutter/material.dart';
import '../models/vehicle.dart';
import '../models/station.dart';
import '../models/unit.dart';
import '../services/api_service.dart';

class LogSessionScreen extends StatefulWidget {
  @override
  _LogSessionScreenState createState() => _LogSessionScreenState();
}

class _LogSessionScreenState extends State<LogSessionScreen> {
  String? _selectedPlateNo;
  String? _selectedStationId;
  String? _selectedUnitId;
  final _startController = TextEditingController();
  final _endController = TextEditingController();
  final _kwhController = TextEditingController();
  final _rateController = TextEditingController();
  bool _isLoading = false;

  List<Vehicle> _vehicles = [];
  List<Station> _stations = [];
  List<Unit> _units = [];
  bool _isLoadingData = true;

  @override
  void initState() {
    super.initState();
    _fetchData();
  }

  void _fetchData() async {
    final vehicles = await ApiService.getVehicles();
    final stations = await ApiService.getStations();
    final units = await ApiService.getUnits();
    setState(() {
      _vehicles = vehicles;
      _stations = stations;
      _units = units;
      _isLoadingData = false;
    });
  }

  void _submitForm() async {
    if (_selectedPlateNo == null || _selectedStationId == null || _selectedUnitId == null || _startController.text.isEmpty || _endController.text.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Please fill all fields')));
      return;
    }

    setState(() => _isLoading = true);

    bool success = await ApiService.addSession({
      'plate_no': _selectedPlateNo!,
      'station_id': _selectedStationId!,
      'unit_id': _selectedUnitId!,
      'start_time': _startController.text,
      'end_time': _endController.text,
      'kwh': _kwhController.text,
      'rate': _rateController.text,
    });

    setState(() => _isLoading = false);

    if (success) {
      Navigator.pop(context, true);
    } else {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error logging session')));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoadingData) {
      return Scaffold(appBar: AppBar(title: Text('Log Session')), body: Center(child: CircularProgressIndicator()));
    }

    List<Unit> availableUnits = _selectedStationId == null 
        ? [] 
        : _units.where((u) => u.stationId == _selectedStationId).toList();

    if (_selectedUnitId != null && !availableUnits.any((u) => u.unitId == _selectedUnitId)) {
      _selectedUnitId = null;
    }

    return Scaffold(
      appBar: AppBar(title: Text('Log Session')),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: SingleChildScrollView(
          child: Column(
            children: [
              DropdownButtonFormField<String>(
                value: _selectedPlateNo,
                decoration: InputDecoration(labelText: 'Plate Number'),
                items: _vehicles.map((v) => DropdownMenuItem(value: v.plateNo, child: Text(v.plateNo))).toList(),
                onChanged: (val) => setState(() => _selectedPlateNo = val),
              ),
              DropdownButtonFormField<String>(
                value: _selectedStationId,
                decoration: InputDecoration(labelText: 'Station ID'),
                items: _stations.map((s) => DropdownMenuItem(value: s.stationId, child: Text('${s.stationId} (${s.location})'))).toList(),
                onChanged: (val) => setState(() => _selectedStationId = val),
              ),
              DropdownButtonFormField<String>(
                value: _selectedUnitId,
                decoration: InputDecoration(labelText: 'Unit ID'),
                items: availableUnits.map((u) => DropdownMenuItem(value: u.unitId, child: Text(u.unitId))).toList(),
                onChanged: (val) => setState(() => _selectedUnitId = val),
              ),
              TextField(controller: _startController, decoration: InputDecoration(labelText: 'Start Time (YYYY-MM-DD HH:MM:SS)')),
              TextField(controller: _endController, decoration: InputDecoration(labelText: 'End Time (YYYY-MM-DD HH:MM:SS)')),
              TextField(controller: _kwhController, decoration: InputDecoration(labelText: 'kWh Consumed'), keyboardType: TextInputType.number),
              TextField(controller: _rateController, decoration: InputDecoration(labelText: 'Cost Per kWh'), keyboardType: TextInputType.number),
              SizedBox(height: 20),
              _isLoading 
                ? CircularProgressIndicator()
                : ElevatedButton(onPressed: _submitForm, child: Text('Log Session'))
            ],
          ),
        ),
      ),
    );
  }
}
