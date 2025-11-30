<?php
// app/models/Enrollment.php

class Enrollment {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create(int $memberId, int $activityId): bool {
        $sql = "INSERT INTO enrollments(member_id, activity_id) VALUES(?,?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$memberId, $activityId]);
    }

    public function allForMember(int $memberId): array {
        $sql = "
            SELECT e.id, e.enrolled_at, a.title, a.day_of_week, a.start_time, a.end_time,
                   u.name AS coach_name
            FROM enrollments e
            JOIN activities a ON a.id = e.activity_id
            JOIN users u ON u.id = a.coach_id
            WHERE e.member_id = ?
            ORDER BY e.enrolled_at DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$memberId]);
        return $stmt->fetchAll();
    }

    // admin/coach list avec jointures
    public function allWithDetails(): array {
        $sql = "
            SELECT e.id, e.enrolled_at,
                   m.name AS member_name, m.email AS member_email,
                   a.title AS activity_title, a.day_of_week, a.start_time, a.end_time,
                   c.name AS coach_name
            FROM enrollments e
            JOIN users m ON m.id = e.member_id
            JOIN activities a ON a.id = e.activity_id
            JOIN users c ON c.id = a.coach_id
            ORDER BY e.enrolled_at DESC
        ";
        return $this->db->query($sql)->fetchAll();
    }

    public function exists(int $memberId, int $activityId): bool {
        $stmt = $this->db->prepare("SELECT id FROM enrollments WHERE member_id=? AND activity_id=?");
        $stmt->execute([$memberId, $activityId]);
        return (bool)$stmt->fetch();
    }
    public function allForCoach(int $coachId): array {
    $sql = "
        SELECT e.id, e.enrolled_at,
               m.name AS member_name, m.email AS member_email,
               a.title AS activity_title, a.day_of_week, a.start_time, a.end_time,
               c.name AS coach_name
        FROM enrollments e
        JOIN users m ON m.id = e.member_id
        JOIN activities a ON a.id = e.activity_id
        JOIN users c ON c.id = a.coach_id
        WHERE a.coach_id = ?
        ORDER BY e.enrolled_at DESC
    ";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$coachId]);
    return $stmt->fetchAll();
}

}
