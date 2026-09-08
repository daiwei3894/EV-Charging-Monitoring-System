import 'package:flutter/material.dart';
import '../models/station.dart';
import '../services/api_service.dart';

class AddUnitScreen extends StatefulWidget {
  final String? preselectedStationId;

  AddUnitScreen({this.preselectedStationId});

  @override
  _AddUnitScreenState createState() => _AddUnitScreenState();
}

class _AddUnitScreenState extends State<AddUnitScreen> {
  String? _selectedStationId;
  String _connector = 'Type 2';
  final _powerController = TextEditingController();
  final _rateController = TextEditingController();
  String _status = 'Available';
  bool _isLoading = false;

  List<Station> _stations = [];
  bool _isLoadingData = true;

  @override
  void initState() {
    super.initState();
    _selectedStationId = widget.preselectedStationId;
    _fetchData();
  }

  void _fetchData() async {
    final stations = await ApiService.getStations();
    setState(() {
      _stations = stations;
      _isLoadingData = false;
    });
  }

  void _submitForm() async {
    if (_selectedStationId == null || _powerController.text.isEmpty || _rateController.text.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('All fields are required')));
      return;
    }

    setState(() => _isLoading = true);

    bool success = await ApiService.addUnit({
      'station_id': _selectedStationId!,
      'connector_type': _connector,
      'power_output': _powerController.text,
      'unit_rate': _rateController.text,
      'unit_status': _status,
    });

    setState(() => _isLoading = false);

    if (success) {
      Navigator.pop(context, true);
    } else {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error adding unit')));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoadingData) {
      return Scaffold(appBar: AppBar(title: Text('Add Unit')), body: Center(child: CircularProgressIndicator()));
    }

    return Scaffold(
      appBar: AppBar(title: Text('Add Unit')),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: SingleChildScrollView(
          child: Column(
            children: [
              DropdownButtonFormField<String>(
                value: _selectedStationId,
                decoration: InputDecoration(labelText: 'Station ID'),
                items: _stations.map((s) => DropdownMenuItem(value: s.stationId, child: Text('${s.stationId} (${s.location})'))).toList(),
                onChanged: widget.preselectedStationId != null 
                    ? null // Disable changing station if it was preselected from details screen
                    : (val) => setState(() => _selectedStationId = val),
              ),
              DropdownButtonFormField<String>(
                value: _connector,
                decoration: InputDecoration(labelText: 'Connector Type'),
                items: ['Type 2', 'CCS2', 'CHAdeMO'].map((c) => DropdownMenuItem(value: c, child: Text(c))).toList(),
                onChanged: (val) => setState(() => _connector = val!),
              ),
              TextField(controller: _powerController, decoration: InputDecoration(labelText: 'Power Output (kW)'), keyboardType: TextInputType.number),
              TextField(controller: _rateController, decoration: InputDecoration(labelText: 'Unit Rate (\$/kWh)'), keyboardType: TextInputType.number),
              DropdownButtonFormField<String>(
                value: _status,
                decoration: InputDecoration(labelText: 'Status'),
                items: ['Available', 'In Use', 'Unavailable', 'Maintenance'].map((s) => DropdownMenuItem(value: s, child: Text(s))).toList(),
                onChanged: (val) => setState(() => _status = val!),
              ),
              SizedBox(height: 20),
              _isLoading 
                ? CircularProgressIndicator()
                : ElevatedButton(onPressed: _submitForm, child: Text('Add Unit'))
            ],
          ),
        ),
      ),
    );
  }
}
