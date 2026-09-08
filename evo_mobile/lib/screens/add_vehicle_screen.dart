import 'package:flutter/material.dart';
import '../services/api_service.dart';

class AddVehicleScreen extends StatefulWidget {
  @override
  _AddVehicleScreenState createState() => _AddVehicleScreenState();
}

class _AddVehicleScreenState extends State<AddVehicleScreen> {
  final _plateController = TextEditingController();
  String _brand = 'Tesla';
  final _modelController = TextEditingController();
  final _batteryController = TextEditingController();
  bool _isLoading = false;

  final List<String> _brands = ['Tesla', 'BYD', 'Nissan', 'BMW', 'Audi', 'Ford', 'Hyundai', 'Other'];

  void _submitForm() async {
    if (_plateController.text.isEmpty || _modelController.text.isEmpty || _batteryController.text.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('All fields are required')));
      return;
    }

    setState(() => _isLoading = true);

    bool success = await ApiService.addVehicle({
      'plate_no': _plateController.text,
      'brand': _brand,
      'model': _modelController.text,
      'battery_capacity': _batteryController.text,
    });

    setState(() => _isLoading = false);

    if (success) {
      Navigator.pop(context, true);
    } else {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error adding vehicle or plate exists')));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('Add Vehicle')),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            TextField(controller: _plateController, decoration: InputDecoration(labelText: 'Plate Number')),
            DropdownButtonFormField<String>(
              value: _brand,
              decoration: InputDecoration(labelText: 'Brand'),
              items: _brands.map((b) => DropdownMenuItem(value: b, child: Text(b))).toList(),
              onChanged: (val) => setState(() => _brand = val!),
            ),
            TextField(controller: _modelController, decoration: InputDecoration(labelText: 'Model')),
            TextField(controller: _batteryController, decoration: InputDecoration(labelText: 'Battery Capacity (kWh)'), keyboardType: TextInputType.number),
            SizedBox(height: 20),
            _isLoading 
              ? CircularProgressIndicator()
              : ElevatedButton(onPressed: _submitForm, child: Text('Register Vehicle'))
          ],
        ),
      ),
    );
  }
}
