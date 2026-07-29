<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Appointment;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth('admin');
        $appointments = new Appointment();
        $appointments->expirePastAppointments();
        $month = $_GET['month'] ?? date('Y-m');

        $this->view('admin/dashboard', [
            'title' => 'Dashboard Admin',
            'pendingAppointments' => $appointments->pending(),
            'calendarAppointments' => $appointments->calendarForMonth($month),
            'calendarMonth' => $month,
        ]);
    }
}
