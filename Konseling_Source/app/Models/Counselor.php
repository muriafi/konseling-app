<?php

namespace App\Models;

class Counselor extends Model
{
    public function allActive(): array
    {
        return $this->db
            ->query('SELECT c.*, u.username FROM counselors c JOIN users u ON u.id = c.user_id WHERE c.is_active = 1 ORDER BY c.display_name')
            ->fetchAll();
    }

    public function all(): array
    {
        return $this->db
            ->query('SELECT c.*, u.name, u.username FROM counselors c JOIN users u ON u.id = c.user_id ORDER BY c.is_active DESC, c.display_name')
            ->fetchAll();
    }

    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM counselors WHERE user_id = ? LIMIT 1');
        $stmt->execute([$userId]);
        return $stmt->fetch() ?: null;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM counselors WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(int $userId, string $displayName, ?string $specialization, ?string $bio): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO counselors (user_id, display_name, specialization, bio) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $displayName, $specialization, $bio]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $displayName, ?string $specialization, ?string $bio, bool $isActive): void
    {
        $stmt = $this->db->prepare(
            'UPDATE counselors SET display_name = ?, specialization = ?, bio = ?, is_active = ? WHERE id = ?'
        );
        $stmt->execute([$displayName, $specialization, $bio, $isActive ? 1 : 0, $id]);
    }

    public function deactivate(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE counselors SET is_active = 0 WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function availableForSlot(string $date, string $startTime, string $endTime): array
    {
        $stmt = $this->db->prepare(
            "SELECT c.*
             FROM counselors c
             WHERE c.is_active = 1
               AND NOT EXISTS (
                 SELECT 1 FROM appointments a
                 WHERE a.counselor_id = c.id
                   AND a.appointment_date = ?
                   AND a.start_time = ?
                   AND a.end_time = ?
                   AND a.status IN ('pending', 'active')
               )
               AND NOT EXISTS (
                 SELECT 1 FROM holidays h
                 WHERE h.holiday_date = ?
                   AND (h.counselor_id IS NULL OR h.counselor_id = c.id)
               )
             ORDER BY c.display_name"
        );
        $stmt->execute([$date, $startTime, $endTime, $date]);
        return $stmt->fetchAll();
    }
}

