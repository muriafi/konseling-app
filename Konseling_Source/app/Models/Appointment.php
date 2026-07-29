<?php

namespace App\Models;

use DateTimeImmutable;
use Throwable;

class Appointment extends Model
{
    public function openForClient(int $clientId): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM appointments WHERE client_id = ? AND status IN ('pending', 'active') LIMIT 1");
        $stmt->execute([$clientId]);
        return $stmt->fetch() ?: null;
    }

    public function forClient(int $clientId): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, c.display_name AS counselor_name
             FROM appointments a
             JOIN counselors c ON c.id = a.counselor_id
             WHERE a.client_id = ?
             ORDER BY a.appointment_date DESC, a.start_time DESC'
        );
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }

    public function findForClient(int $id, int $clientId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, c.display_name AS counselor_name, n.summary, n.recommendation, n.visible_to_client
             FROM appointments a
             JOIN counselors c ON c.id = a.counselor_id
             LEFT JOIN counseling_notes n ON n.appointment_id = a.id
             WHERE a.id = ? AND a.client_id = ?
             LIMIT 1'
        );
        $stmt->execute([$id, $clientId]);
        return $stmt->fetch() ?: null;
    }

    public function pending(): array
    {
        return $this->db
            ->query(
                "SELECT a.*, u.name AS client_name, u.nrp AS client_nrp, c.display_name AS counselor_name
                 FROM appointments a
                 JOIN users u ON u.id = a.client_id
                 JOIN counselors c ON c.id = a.counselor_id
                 WHERE a.status = 'pending'
                 ORDER BY a.created_at"
            )
            ->fetchAll();
    }

    public function calendarForMonth(string $month): array
    {
        $start = date('Y-m-01', strtotime($month . '-01'));
        $end = date('Y-m-t', strtotime($start));

        $stmt = $this->db->prepare(
            "SELECT a.*, u.name AS client_name, u.nrp AS client_nrp, c.display_name AS counselor_name
             FROM appointments a
             JOIN users u ON u.id = a.client_id
             JOIN counselors c ON c.id = a.counselor_id
             WHERE a.appointment_date BETWEEN ? AND ?
             ORDER BY a.appointment_date, a.start_time, c.display_name"
        );
        $stmt->execute([$start, $end]);
        return $stmt->fetchAll();
    }

    public function statusCounts(): array
    {
        $counts = [
            'pending' => 0,
            'completed' => 0,
            'cancelled' => 0,
        ];

        $rows = $this->db
            ->query("SELECT status, COUNT(*) AS total FROM appointments GROUP BY status")
            ->fetchAll();

        foreach ($rows as $row) {
            if (array_key_exists($row['status'], $counts)) {
                $counts[$row['status']] = (int) $row['total'];
            }
        }

        return $counts;
    }

    public function allForReport(): array
    {
        return $this->db
            ->query(
                "SELECT a.*, u.name AS client_name, u.nrp AS client_nrp, c.display_name AS counselor_name
                 FROM appointments a
                 JOIN users u ON u.id = a.client_id
                 JOIN counselors c ON c.id = a.counselor_id
                 ORDER BY a.appointment_date DESC, a.start_time DESC, a.created_at DESC"
            )
            ->fetchAll();
    }

    public function findForReport(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT a.*, u.name AS client_name, u.nrp AS client_nrp, c.display_name AS counselor_name
             FROM appointments a
             JOIN users u ON u.id = a.client_id
             JOIN counselors c ON c.id = a.counselor_id
             WHERE a.id = ?
             LIMIT 1"
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function historyForClient(int $clientId): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, c.display_name AS counselor_name, n.summary, n.recommendation, n.visible_to_client
             FROM appointments a
             JOIN counselors c ON c.id = a.counselor_id
             LEFT JOIN counseling_notes n ON n.appointment_id = a.id
             WHERE a.client_id = ?
             ORDER BY a.appointment_date DESC, a.start_time DESC'
        );
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }

    public function counselorHasClient(int $counselorId, int $clientId): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM appointments WHERE counselor_id = ? AND client_id = ?');
        $stmt->execute([$counselorId, $clientId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function forCounselor(int $counselorId): array
    {
        $stmt = $this->db->prepare(
            "SELECT a.*, u.name AS client_name
             FROM appointments a
             JOIN users u ON u.id = a.client_id
             WHERE a.counselor_id = ?
               AND a.status IN ('active', 'completed', 'expired')
             ORDER BY a.appointment_date, a.start_time"
        );
        $stmt->execute([$counselorId]);
        return $stmt->fetchAll();
    }

    public function findForCounselor(int $id, int $counselorId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, u.name AS client_name, u.nrp AS client_nrp, u.username AS client_username, n.summary, n.recommendation, n.visible_to_client
             FROM appointments a
             JOIN users u ON u.id = a.client_id
             LEFT JOIN counseling_notes n ON n.appointment_id = a.id
             WHERE a.id = ? AND a.counselor_id = ?
             LIMIT 1'
        );
        $stmt->execute([$id, $counselorId]);
        return $stmt->fetch() ?: null;
    }

    public function createRequest(int $clientId, int $counselorId, string $date, string $startTime, string $requestNote = ''): bool
    {
        $endTime = date('H:i:s', strtotime($startTime . ' +1 hour'));
        $stmt = $this->db->prepare(
            'INSERT INTO appointments (client_id, counselor_id, appointment_date, start_time, end_time, request_note)
             VALUES (?, ?, ?, ?, ?, ?)'
        );

        return $stmt->execute([$clientId, $counselorId, $date, $startTime, $endTime, $requestNote ?: null]);
    }

    public function createDirect(int $clientId, int $counselorId, string $date, string $startTime, string $status): bool
    {
        $endTime = date('H:i:s', strtotime($startTime . ' +1 hour'));
        $stmt = $this->db->prepare(
            'INSERT INTO appointments (client_id, counselor_id, appointment_date, start_time, end_time, status)
             VALUES (?, ?, ?, ?, ?, ?)'
        );

        return $stmt->execute([$clientId, $counselorId, $date, $startTime, $endTime, $status]);
    }

    public function updateDirect(int $id, int $clientId, int $counselorId, string $date, string $startTime, string $status): bool
    {
        $endTime = date('H:i:s', strtotime($startTime . ' +1 hour'));
        $stmt = $this->db->prepare(
            'UPDATE appointments
             SET client_id = ?, counselor_id = ?, appointment_date = ?, start_time = ?, end_time = ?, status = ?
             WHERE id = ?'
        );

        return $stmt->execute([$clientId, $counselorId, $date, $startTime, $endTime, $status, $id]);
    }

    public function approve(int $id, int $adminId, string $note = ''): bool
    {
        try {
            $this->db->beginTransaction();
            $appointment = $this->findLocked($id);
            if (!$appointment || $appointment['status'] !== 'pending') {
                $this->db->rollBack();
                return false;
            }

            $stmt = $this->db->prepare(
                "UPDATE appointments
                 SET status = 'active', approved_by = ?, approved_at = NOW(), admin_note = ?
                 WHERE id = ? AND status = 'pending'"
            );
            $stmt->execute([$adminId, $note ?: null, $id]);
            $this->log($id, $adminId, 'approve', 'pending', 'active', $note);
            $this->db->commit();
            return true;
        } catch (Throwable) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }

    public function reject(int $id, int $adminId, string $note): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE appointments
             SET status = 'rejected', rejected_by = ?, rejected_at = NOW(), admin_note = ?
             WHERE id = ? AND status = 'pending'"
        );
        $success = $stmt->execute([$adminId, $note, $id]) && $stmt->rowCount() > 0;
        if ($success) {
            $this->log($id, $adminId, 'reject', 'pending', 'rejected', $note);
        }
        return $success;
    }

    public function cancelActive(int $id, int $adminId, string $note = ''): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE appointments
             SET status = 'cancelled', admin_note = ?
             WHERE id = ? AND status = 'active'"
        );
        $success = $stmt->execute([$note ?: null, $id]) && $stmt->rowCount() > 0;
        if ($success) {
            $this->log($id, $adminId, 'cancel', 'active', 'cancelled', $note ?: 'Jadwal dibatalkan oleh admin.');
        }
        return $success;
    }

    public function saveNote(int $appointmentId, int $counselorId, string $summary, ?string $recommendation): bool
    {
        try {
            $this->db->beginTransaction();
            $appointment = $this->findLocked($appointmentId);
            if (!$appointment || (int) $appointment['counselor_id'] !== $counselorId || !$this->hasEnded($appointment)) {
                $this->db->rollBack();
                return false;
            }

            $stmt = $this->db->prepare(
                'INSERT INTO counseling_notes (appointment_id, counselor_id, summary, recommendation)
                 VALUES (?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE summary = VALUES(summary), recommendation = VALUES(recommendation), updated_at = NOW()'
            );
            $stmt->execute([$appointmentId, $counselorId, $summary, $recommendation]);

            $previous = $appointment['status'];
            $update = $this->db->prepare("UPDATE appointments SET status = 'completed' WHERE id = ?");
            $update->execute([$appointmentId]);
            $this->log($appointmentId, (int) $_SESSION['user']['id'], 'save_note', $previous, 'completed', 'Catatan konseling disimpan.');
            $this->db->commit();
            return true;
        } catch (Throwable) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }

    public function expirePastAppointments(): void
    {
        $this->db->exec(
            "UPDATE appointments SET status = 'expired' WHERE status = 'active' AND TIMESTAMP(appointment_date, end_time) < NOW()"
        );
    }

    public function hasEnded(array $appointment): bool
    {
        $end = new DateTimeImmutable($appointment['appointment_date'] . ' ' . $appointment['end_time']);
        return $end <= new DateTimeImmutable('now');
    }

    private function findLocked(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM appointments WHERE id = ? FOR UPDATE');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    private function log(int $appointmentId, int $actorId, string $action, ?string $previousStatus, ?string $newStatus, ?string $note): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO appointment_logs (appointment_id, actor_id, action, previous_status, new_status, note)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$appointmentId, $actorId, $action, $previousStatus, $newStatus, $note]);
    }
}
