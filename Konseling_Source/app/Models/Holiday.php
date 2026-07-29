<?php

namespace App\Models;

class Holiday extends Model
{
    public function all(): array
    {
        return $this->db
            ->query('SELECT h.*, c.display_name AS counselor_name FROM holidays h LEFT JOIN counselors c ON c.id = h.counselor_id ORDER BY h.holiday_date DESC')
            ->fetchAll();
    }

    public function create(?int $counselorId, string $date, string $title, ?string $description, int $createdBy): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO holidays (counselor_id, holiday_date, title, description, created_by) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$counselorId, $date, $title, $description, $createdBy]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM holidays WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function isHoliday(string $date, ?int $counselorId = null): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM holidays WHERE holiday_date = ? AND (counselor_id IS NULL OR counselor_id = ?)'
        );
        $stmt->execute([$date, $counselorId]);
        return (int) $stmt->fetchColumn() > 0;
    }
}

