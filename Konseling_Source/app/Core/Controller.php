<?php

namespace App\Core;

class Controller
{
    protected function view(string $view, array $data = []): void
    {
        View::render($view, $data);
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }

    protected function requireAuth(?string $role = null): array
    {
        if (!isset($_SESSION['user'])) {
            $this->redirect('/login');
        }

        if ($role !== null && $_SESSION['user']['role'] !== $role) {
            $this->redirect($this->dashboardPath($_SESSION['user']['role']));
        }

        return $_SESSION['user'];
    }

    protected function guestOnly(): void
    {
        if (isset($_SESSION['user'])) {
            $this->redirect($this->dashboardPath($_SESSION['user']['role']));
        }
    }

    protected function dashboardPath(string $role): string
    {
        return match ($role) {
            'admin' => '/admin/dashboard',
            'counselor' => '/counselor/dashboard',
            default => '/client/dashboard',
        };
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function validateCsrf(): void
    {
        $token = $_POST['_token'] ?? '';
        if (!hash_equals($_SESSION['_token'] ?? '', $token)) {
            http_response_code(419);
            exit('Sesi form tidak valid. Silakan kembali dan coba lagi.');
        }
    }
}

