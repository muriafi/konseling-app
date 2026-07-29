<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Appointment;
use App\Models\Counselor;
use App\Models\User;

class CounselingHistoryController extends Controller
{
    public function show(): void
    {
        $user = $this->requireAuth();
        $clientId = (int) ($_GET['client_id'] ?? $_GET['id'] ?? 0);
        $client = (new User())->findClient($clientId);

        if (!$client) {
            $this->flash('error', 'Data mahasiswa tidak ditemukan.');
            $this->redirect($this->dashboardPath($user['role']));
        }

        if ($user['role'] === 'client' && $user['id'] !== $clientId) {
            $this->flash('error', 'Riwayat mahasiswa tidak dapat diakses.');
            $this->redirect('/client/dashboard');
        }

        if ($user['role'] === 'counselor') {
            $counselor = (new Counselor())->findByUserId($user['id']);
            $allowed = $counselor && (new Appointment())->counselorHasClient((int) $counselor['id'], $clientId);
            if (!$allowed) {
                $this->flash('error', 'Riwayat mahasiswa tidak dapat diakses.');
                $this->redirect('/counselor/dashboard');
            }
        }

        if (!in_array($user['role'], ['admin', 'counselor', 'client'], true)) {
            $this->redirect($this->dashboardPath($user['role']));
        }

        $this->view('history/show', [
            'title' => 'Riwayat Konseling',
            'client' => $client,
            'appointments' => (new Appointment())->historyForClient($clientId),
            'backUrl' => $this->backUrl($user['role']),
            'viewerRole' => $user['role'],
        ]);
    }

    private function backUrl(string $role): string
    {
        return match ($role) {
            'admin' => '/admin/clients',
            'counselor' => '/counselor/dashboard',
            default => '/client/dashboard',
        };
    }
}
