import 'package:flutter/material.dart';
import '../models/issue.dart';
import '../services/api_service.dart';
import 'report_issue_screen.dart';

class IssuesScreen extends StatefulWidget {
  @override
  _IssuesScreenState createState() => _IssuesScreenState();
}

class _IssuesScreenState extends State<IssuesScreen> {
  late Future<List<Issue>> _issuesFuture;

  @override
  void initState() {
    super.initState();
    _loadIssues();
  }

  void _loadIssues() {
    setState(() {
      _issuesFuture = ApiService.getIssues();
    });
  }

  void _resolveIssue(Issue issue) async {
    bool success = await ApiService.updateIssue(issue.issueId, 'Resolved', issue.unitId);
    if (success) {
      _loadIssues();
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Issue resolved!')));
    } else {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error resolving issue')));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('Reported Issues')),
      body: FutureBuilder<List<Issue>>(
        future: _issuesFuture,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) return Center(child: CircularProgressIndicator());
          if (snapshot.hasError) return Center(child: Text('Error loading issues'));
          if (!snapshot.hasData || snapshot.data!.isEmpty) return Center(child: Text('No issues found'));

          final issues = snapshot.data!;
          return ListView.builder(
            itemCount: issues.length,
            itemBuilder: (context, index) {
              final issue = issues[index];
              return Dismissible(
                key: Key(issue.issueId),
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
                      content: Text("Delete this issue report?"),
                      actions: [
                        TextButton(onPressed: () => Navigator.pop(context, false), child: Text("CANCEL")),
                        TextButton(onPressed: () => Navigator.pop(context, true), child: Text("DELETE")),
                      ],
                    ),
                  );
                },
                onDismissed: (direction) async {
                  await ApiService.deleteIssue(issue.issueId);
                },
                child: Card(
                  margin: EdgeInsets.all(8),
                  child: ListTile(
                    leading: Icon(Icons.warning, color: issue.priority == 'High' ? Colors.red : Colors.orange),
                    title: Text('Unit: ${issue.unitId} - ${issue.status}'),
                    subtitle: Text('${issue.issueDesc}\nDate: ${issue.faultDate}'),
                    isThreeLine: true,
                    trailing: issue.status.toLowerCase() != 'resolved'
                        ? ElevatedButton(
                            onPressed: () => _resolveIssue(issue),
                            child: Text('Resolve'),
                            style: ElevatedButton.styleFrom(backgroundColor: Colors.green, foregroundColor: Colors.white),
                          )
                        : Icon(Icons.check_circle, color: Colors.green),
                  ),
                ),
              );
            },
          );
        },
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () async {
          final result = await Navigator.push(context, MaterialPageRoute(builder: (context) => ReportIssueScreen()));
          if (result == true) _loadIssues();
        },
        child: Icon(Icons.add),
        tooltip: 'Report Issue',
      ),
    );
  }
}
