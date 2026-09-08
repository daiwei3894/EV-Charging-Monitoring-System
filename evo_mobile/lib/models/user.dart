class User {
  final String userId;
  final String name;
  final String role;

  User({required this.userId, required this.name, required this.role});

  factory User.fromJson(Map<String, dynamic> json) {
    return User(
      userId: json['user_id'].toString(),
      name: json['name'],
      role: json['role'],
    );
  }
}
