<?php

namespace App\Models;

class User extends Model
{
    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([$username]);
        return $stmt->fetch() ?: null;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function clients(): array
    {
        return $this->db
            ->query(
                "SELECT u.*,
                        COUNT(a.id) AS appointment_count,
                        MAX(a.appointment_date) AS last_appointment_date
                 FROM users u
                 LEFT JOIN appointments a ON a.client_id = u.id
                 WHERE u.role = 'client'
                 GROUP BY u.id
                 ORDER BY u.name"
            )
            ->fetchAll();
    }

    public function clientCount(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'client'");
        return (int) $stmt->fetchColumn();
    }

    public function findClient(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ? AND role = 'client' LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function createClient(string $name, string $nrp, string $username, string $password, ?string $phone = null): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (name, nrp, phone, username, password_hash, role) VALUES (?, ?, ?, ?, ?, "client")'
        );
        $stmt->execute([$name, $nrp, $phone ?: null, $username, password_hash($password, PASSWORD_DEFAULT)]);
        return (int) $this->db->lastInsertId();
    }

    public function updateClient(
        int $id,
        string $name,
        string $nrp,
        string $username,
        ?string $phone = null,
        bool $isActive = true,
        ?string $password = null
    ): void {
        if ($password !== null && $password !== '') {
            $stmt = $this->db->prepare(
                "UPDATE users
                 SET name = ?, nrp = ?, username = ?, phone = ?, password_hash = ?, is_active = ?
                 WHERE id = ? AND role = 'client'"
            );
            $stmt->execute([$name, $nrp, $username, $phone ?: null, password_hash($password, PASSWORD_DEFAULT), $isActive ? 1 : 0, $id]);
            return;
        }

        $stmt = $this->db->prepare(
            "UPDATE users
             SET name = ?, nrp = ?, username = ?, phone = ?, is_active = ?
             WHERE id = ? AND role = 'client'"
        );
        $stmt->execute([$name, $nrp, $username, $phone ?: null, $isActive ? 1 : 0, $id]);
    }

    public function createCounselorUser(string $name, string $username, string $password): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (name, username, password_hash, role) VALUES (?, ?, ?, "counselor")'
        );
        $stmt->execute([$name, $username, password_hash($password, PASSWORD_DEFAULT)]);
        return (int) $this->db->lastInsertId();
    }

    public function updateProfile(int $id, string $name, ?string $phone = null, ?string $password = null): void
    {
        if ($password !== null && $password !== '') {
            $stmt = $this->db->prepare('UPDATE users SET name = ?, phone = ?, password_hash = ? WHERE id = ?');
            $stmt->execute([$name, $phone ?: null, password_hash($password, PASSWORD_DEFAULT), $id]);
            return;
        }

        $stmt = $this->db->prepare('UPDATE users SET name = ?, phone = ? WHERE id = ?');
        $stmt->execute([$name, $phone ?: null, $id]);
    }
}
