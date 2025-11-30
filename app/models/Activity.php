<?php

class Activity {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function allWithCoach(): array {
        $sql = "
            SELECT a.*,
                   u.name AS coach_name,
                   (SELECT COUNT(*) FROM enrollments e WHERE e.activity_id = a.id) AS enrolled_count
            FROM activities a
            JOIN users u ON u.id = a.coach_id
            ORDER BY a.id DESC
        ";
        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array {
        $sql = "
            SELECT a.*, u.name AS coach_name
            FROM activities a
            JOIN users u ON u.id = a.coach_id
            WHERE a.id = ?
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $act = $stmt->fetch();
        return $act ?: null;
    }

    public function create(array $data): bool {
        $sql = "
            INSERT INTO activities(title, description, day_of_week, start_time, end_time, capacity, coach_id)
            VALUES(?,?,?,?,?,?,?)
        ";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['title'],
            $data['description'],
            $data['day_of_week'],
            $data['start_time'],
            $data['end_time'],
            $data['capacity'],
            $data['coach_id']
        ]);
    }

    public function update(int $id, array $data): bool {
        $sql = "
            UPDATE activities
            SET title=?, description=?, day_of_week=?, start_time=?, end_time=?, capacity=?, coach_id=?
            WHERE id=?
        ";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['title'],
            $data['description'],
            $data['day_of_week'],
            $data['start_time'],
            $data['end_time'],
            $data['capacity'],
            $data['coach_id'],
            $id
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM activities WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function coaches(): array {
        $stmt = $this->db->query("SELECT id, name FROM users WHERE role='coach' ORDER BY name");
        return $stmt->fetchAll();
    }
public function search(string $term): array
{
    $sql = "
        SELECT a.*,
               u.name AS coach_name,
               (SELECT COUNT(*) 
                FROM enrollments e 
                WHERE e.activity_id = a.id) AS enrolled_count
        FROM activities a
        JOIN users u ON u.id = a.coach_id
        WHERE 
            a.title LIKE ?
            OR a.description LIKE ?
            OR u.name LIKE ?
            OR a.day_of_week LIKE ?
            OR a.start_time LIKE ?
            OR a.end_time LIKE ?
            OR CAST(a.capacity AS CHAR) LIKE ?
        ORDER BY a.id DESC
    ";

    $stmt = $this->db->prepare($sql);

    $like = '%' . $term . '%';

    $stmt->execute([
        $like, // title
        $like, // description
        $like, // coach name
        $like, // day_of_week
        $like, // start_time
        $like, // end_time
        $like  // capacity
    ]);

    return $stmt->fetchAll();
}


}
