<?php

class Notification
{
    protected PDO $db;

   public function __construct()
{
    $this->db = Database::getInstance();
}


    // Créer une notification pour TOUS les adhérents quand un coach ajoute une activité
    public function createForAllMembersOnActivity(int $activityId, string $message): void
    {
        $sql = "
            INSERT INTO notifications (user_id, activity_id, message)
            SELECT id, :activity_id, :message
            FROM users
            WHERE role = 'member'
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':activity_id' => $activityId,
            ':message'     => $message,
        ]);
    }

    // Nombre de notifications non lues pour un user
    public function countUnreadByUser(int $userId): int
    {
        $sql = "SELECT COUNT(*) FROM notifications WHERE user_id = :uid AND is_read = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uid' => $userId]);
        return (int)$stmt->fetchColumn();
    }

    // Liste des notifications d’un user (les plus récentes en premier)
    public function getByUser(int $userId): array
    {
        $sql = "
            SELECT n.*, a.title AS activity_title
            FROM notifications n
            LEFT JOIN activities a ON a.id = n.activity_id
            WHERE n.user_id = :uid
            ORDER BY n.created_at DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    // Marquer toutes les notifications comme lues pour un user
    public function markAllReadByUser(int $userId): void
    {
        $sql = "UPDATE notifications SET is_read = 1 WHERE user_id = :uid";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uid' => $userId]);
    }
}
