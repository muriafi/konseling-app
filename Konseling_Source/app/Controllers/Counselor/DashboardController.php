<?php

namespace App\Controllers\Counselor;

use App\Core\Controller;
use App\Models\Appointment;
use App\Models\Counselor;

class DashboardController extends Controller
{
    public function index(): void
    {
        $user = $this->requireAuth('counselor');
        $counselor = (new Counselor())->findByUserId($user['id']);

        if (!$counselor) {
            $this->flash('error', 'Profil konselor belum tersedia.');
            $this->redirect('/');
        }

        $appointmentModel = new Appointment();
        $appointmentModel->expirePastAppointments();
        $appointments = $appointmentModel->forCounselor((int) $counselor['id']);

        $today = date('Y-m-d');
        $this->view('counselor/dashboard', [
            'title' => 'Dashboard Konselor',
            'counselor' => $counselor,
            'todayAppointments' => array_values(array_filter($appointments, fn ($a) => $a['appointment_date'] === $today)),
            'pastAppointments' => array_values(array_filter($appointments, fn ($a) => $a['appointment_date'] < $today || $a['status'] === 'completed' || $a['status'] === 'expired')),
            'futureAppointments' => array_values(array_filter($appointments, fn ($a) => $a['appointment_date'] > $today && $a['status'] === 'active')),
        ]);
    }
}

