import 'package:flutter/material.dart';
import '../models/station.dart';
import '../models/unit.dart';
import '../services/api_service.dart';

class ReportIssueScreen extends StatefulWidget {
  @override
  _ReportIssueScreenState createState() => _ReportIssueScreenState();
}

class _ReportIssueScreenState extends State<ReportIssueScreen> {
  String? _selectedStationId;
  String? _selectedUnitId;
  final _descController = TextEditingController();
  final _opNoteController = TextEditingController();
  String _priority = 'High';
  bool _isLoading = false;

  List<Station> _stations = [];
  List<Unit> _units = [];
  bool _isLoadingData = true;

  @override
  void initState() {
    super.initState();
    _fetchData();
  }

  void _fetchData() async {
    final stations = await ApiService.getStations();
    final units = await ApiService.getUnits();
    setState(() {
      _stations = stations;
      _units = units;
      _isLoadingData = false;
    });
  }

  void _submitForm() async {
    if (_selectedStationId == null || _selectedUnitId == null || _descController.text.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Station ID, Unit ID, and Description are required')));
      return;
    }

    setState(() => _isLoading = true);

    bool success = await ApiService.addIssue({
      'station_id': _selectedStationId!,
      'unit_id': _selectedUnitId!,
      'issue_desc': _descController.text,
      'priority': _priority,
      'operator_note': _opNoteController.text,
      'operator_id': 'OP1001',
    });

    setState(() => _isLoading = false);

    if (success) {
      Navigator.pop(context, true);
    } else {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error reporting issue')));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoadingData) {
      return Scaffold(appBar: AppBar(title: Text('Report Issue')), body: Center(child: CircularProgressIndicator()));
    }

    // Filter units based on selected station
    List<Unit> availableUnits = _selectedStationId == null 
        ? [] 
        : _units.where((u) => u.stationId == _selectedStationId).toList();

    // Ensure selected unit is valid for the current station
    if (_selectedUnitId != null && !availableUnits.any((u) => u.unitId == _selectedUnitId)) {
      _selectedUnitId = null;
    }

    return Scaffold(
      appBar: AppBar(title: Text('Report Issue')),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: SingleChildScrollView(
          child: Column(
            children: [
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
              TextField(controller: _descController, decoration: InputDecoration(labelText: 'Issue Description'), maxLines: 3),
              TextField(controller: _opNoteController, decoration: InputDecoration(labelText: 'Operator Note (Optional)'), maxLines: 2),
              SizedBox(height: 10),
              DropdownButtonFormField<String>(
                value: _priority,
                decoration: InputDecoration(labelText: 'Priority'),
                items: ['High', 'Medium', 'Low'].map((p) => DropdownMenuItem(value: p, child: Text(p))).toList(),
                onChanged: (val) => setState(() => _priority = val!),
              ),
              SizedBox(height: 20),
              _isLoading 
                ? CircularProgressIndicator()
                : ElevatedButton(onPressed: _submitForm, child: Text('Submit Report'))
            ],
          ),
        ),
      ),
    );
  }
}
