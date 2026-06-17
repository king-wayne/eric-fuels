class Station {
  final int id;
  final String name;
  final String location;

  Station({required this.id, required this.name, required this.location});

  factory Station.fromJson(Map<String, dynamic> json) {
    return Station(
      id: json['id'],
      name: json['name'],
      location: json['location'] ?? '',
    );
  }
}
