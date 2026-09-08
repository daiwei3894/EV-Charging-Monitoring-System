import 'package:flutter/material.dart';
import '../services/api_service.dart';

class AddStationScreen extends StatefulWidget {
  @override
  _AddStationScreenState createState() => _AddStationScreenState();
}

class _AddStationScreenState extends State<AddStationScreen> {
  final _locationController = TextEditingController();
  final _latController = TextEditingController();
  final _lngController = TextEditingController();
  String _status = 'Active';
  bool _isLoading = false;

  void _submitForm() async {
    if (_locationController.text.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Location is required')));
      return;
    }

    setState(() => _isLoading = true);

    bool success = await ApiService.addStation({
      'location': _locationController.text,
      'status': _status,
      'latitude': _latController.text,
      'longitude': _lngController.text,
    });

    setState(() => _isLoading = false);

    if (success) {
      Navigator.pop(context, true);
    } else {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error adding station')));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('Add Station')),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            TextField(controller: _locationController, decoration: InputDecoration(labelText: 'Location / Name')),
            TextField(controller: _latController, decoration: InputDecoration(labelText: 'Latitude (Optional)'), keyboardType: TextInputType.number),
            TextField(controller: _lngController, decoration: InputDecoration(labelText: 'Longitude (Optional)'), keyboardType: TextInputType.number),
            DropdownButtonFormField<String>(
              value: _status,
              decoration: InputDecoration(labelText: 'Status'),
              items: ['Active', 'Inactive', 'Under Construction'].map((s) => DropdownMenuItem(value: s, child: Text(s))).toList(),
              onChanged: (val) => setState(() => _status = val!),
            ),
            SizedBox(height: 20),
            _isLoading 
              ? CircularProgressIndicator()
              : ElevatedButton(onPressed: _submitForm, child: Text('Add Station'))
          ],
        ),
      ),
    );
  }
}
