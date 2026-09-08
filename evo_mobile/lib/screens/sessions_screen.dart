import 'package:flutter/material.dart';
import '../models/session.dart';
import '../services/api_service.dart';
import 'log_session_screen.dart';

class SessionsScreen extends StatefulWidget {
  @override
  _SessionsScreenState createState() => _SessionsScreenState();
}

class _SessionsScreenState extends State<SessionsScreen> {
  late Future<List<Session>> _sessionsFuture;

  @override
  void initState() {
    super.initState();
    _loadSessions();
  }

  void _loadSessions() {
    setState(() {
      _sessionsFuture = ApiService.getSessions();
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('Charging Sessions')),
      body: FutureBuilder<List<Session>>(
        future: _sessionsFuture,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) return Center(child: CircularProgressIndicator());
          if (snapshot.hasError) return Center(child: Text('Error loading sessions'));
          if (!snapshot.hasData || snapshot.data!.isEmpty) return Center(child: Text('No sessions found'));

          final sessions = snapshot.data!;
          return ListView.builder(
            itemCount: sessions.length,
            itemBuilder: (context, index) {
              final session = sessions[index];
              return Dismissible(
                key: Key(session.sessionId),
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
                      content: Text("Delete this charging session and its logs?"),
                      actions: [
                        TextButton(onPressed: () => Navigator.pop(context, false), child: Text("CANCEL")),
                        TextButton(onPressed: () => Navigator.pop(context, true), child: Text("DELETE")),
                      ],
                    ),
                  );
                },
                onDismissed: (direction) async {
                  await ApiService.deleteSession(session.sessionId);
                },
                child: Card(
                  margin: EdgeInsets.all(8),
                  child: ListTile(
                    leading: Icon(Icons.history, color: Colors.blue),
                    title: Text('Plate: ${session.plateNo} (Session ${session.sessionId})'),
                    subtitle: Text('Unit: ${session.unitId}\nStart: ${session.startTime}'),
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
          final result = await Navigator.push(context, MaterialPageRoute(builder: (context) => LogSessionScreen()));
          if (result == true) _loadSessions();
        },
        child: Icon(Icons.add),
        tooltip: 'Log Session',
      ),
    );
  }
}
