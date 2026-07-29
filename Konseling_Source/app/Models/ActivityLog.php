<?php

namespace App\Models;

use Throwable;

class ActivityLog extends Model
{
    public function recordPost(string $path, array $payload): void
    {
        $cleanPayload = $this->sanitizePayload($payload);
        $stmt = $this->db->prepare(
            'INSERT INTO activity_log (user_id, action, method, path, payload, ip_address, user_agent)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            $_SESSION['user']['id'] ?? null,
            $this->actionName($path),
            'POST',
            $path,
            json_encode($cleanPayload, JSON_UNESCAPED_UNICODE),
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
        ]);
    }

    public function all(int $limit = 200): array
    {
        $stmt = $this->db->prepare(
            'SELECT l.*, u.name AS user_name, u.username, u.role
             FROM activity_log l
             LEFT JOIN users u ON u.id = l.user_id
             ORDER BY l.created_at DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function attachLatestLoginToUser(int $userId): void
    {
        $stmt = $this->db->prepare(
            "UPDATE activity_log
             SET user_id = ?
             WHERE user_id IS NULL
               AND action = 'login'
               AND path = '/login'
             ORDER BY id DESC
             LIMIT 1"
        );
        $stmt->execute([$userId]);
    }

    public static function tryRecordPost(string $path, array $payload): void
    {
        try {
            (new self())->recordPost($path, $payload);
        } catch (Throwable) {
            // Logging must not block the main application flow.
        }
    }

    public static function tryAttachLatestLoginToUser(int $userId): void
    {
        try {
            (new self())->attachLatestLoginToUser($userId);
        } catch (Throwable) {
            // Logging must not block the main application flow.
        }
    }

    private function sanitizePayload(array $payload): array
    {
        $blocked = ['password', 'password_confirmation', 'current_password', 'new_password', '_token'];
        foreach ($payload as $key => $value) {
            if (in_array($key, $blocked, true) || str_contains(strtolower((string) $key), 'password')) {
                unset($payload[$key]);
            }
        }

        return $payload;
    }

    private function actionName(string $path): string
    {
        return match ($path) {
            '/login' => 'login',
            '/logout' => 'logout',
            '/register' => 'register_client',
            '/profile' => 'update_profile',
            '/client/appointments' => 'request_appointment',
            '/admin/appointments/approve' => 'approve_appointment',
            '/admin/appointments/reject' => 'reject_appointment',
            '/admin/appointments/cancel' => 'cancel_appointment',
            '/admin/counselors' => 'create_counselor',
            '/admin/counselors/update' => 'update_counselor',
            '/admin/counselors/deactivate' => 'deactivate_counselor',
            '/admin/clients' => 'create_client',
            '/admin/clients/update' => 'update_client',
            '/admin/holidays' => 'create_holiday',
            '/admin/holidays/delete' => 'delete_holiday',
            '/admin/reports' => 'create_appointment',
            '/admin/reports/update' => 'update_appointment',
            '/counselor/appointments/note' => 'save_counseling_note',
            default => trim(str_replace('/', '_', $path), '_') ?: 'post_request',
        };
    }
}
