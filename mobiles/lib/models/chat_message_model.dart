class ChatMessageModel {
  final int id;
  final int senderId;
  final String senderName;
  final String senderRole;
  final String content;
  final DateTime createdAt;

  ChatMessageModel({
    required this.id,
    required this.senderId,
    required this.senderName,
    required this.senderRole,
    required this.content,
    required this.createdAt,
  });

  factory ChatMessageModel.fromJson(Map<String, dynamic> json) {
    return ChatMessageModel(
      id:         json['id'] as int? ?? 0,
      senderId:   json['sender_id'] as int? ?? 0,
      senderName: json['sender_name'] as String? ?? '',
      senderRole: json['sender_role'] as String? ?? '',
      content:    json['content'] as String? ?? '',
      createdAt:  DateTime.tryParse(json['created_at'] as String? ?? '') ?? DateTime.now(),
    );
  }
}
