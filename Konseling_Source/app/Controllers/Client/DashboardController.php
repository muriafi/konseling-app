<?php

namespace App\Controllers\Client;

use App\Core\Controller;
use App\Models\Appointment;

class DashboardController extends Controller
{
    public function index(): void
    {
        $user = $this->requireAuth('client');
        $appointments = new Appointment();
        $appointments->expirePastAppointments();

        $this->view('client/dashboard', [
            'title' => 'Dashboard Mahasiswa',
            'user' => $user,
            'appointments' => $appointments->forClient($user['id']),
            'openAppointment' => $appointments->openForClient($user['id']),
        ]);
    }
}
