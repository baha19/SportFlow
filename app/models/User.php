<?php
// app/models/User.php

class User {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create(array $data): bool {
        $sql = "INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['name'],
            $data['email'],
            $data['password'],
            $data['role']
        ]);
    }

    public function findByEmail(string $email): ?array {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $u = $stmt->fetch();
        return $u ?: null;
    }

    public function emailExists(string $email): bool {
        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        return (bool)$stmt->fetch();
    }

    // CRUD admin
    public function all(): array {
        return $this->db->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
    }

    public function find(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id=?");
        $stmt->execute([$id]);
        $u = $stmt->fetch();
        return $u ?: null;
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE users SET name=?, email=?, role=? WHERE id=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$data['name'],$data['email'],$data['role'],$id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id=?");
        return $stmt->execute([$id]);
    }
}
