<?php

namespace App\Controllers\Counselor;

use App\Core\Controller;
use App\Models\Appointment;
use App\Models\Counselor;

class AppointmentController extends Controller
{
    public function show(): void
    {
        $user = $this->requireAuth('counselor');
        $counselor = (new Counselor())->findByUserId($user['id']);
        $appointment = $counselor
            ? (new Appointment())->findForCounselor((int) ($_GET['id'] ?? 0), (int) $counselor['id'])
            : null;

        if (!$appointment) {
            $this->flash('error', 'Jadwal tidak ditemukan.');
            $this->redirect('/counselor/dashboard');
        }

        $appointmentModel = new Appointment();
        $this->view('counselor/appointment_show', [
            'title' => 'Detail Konseling',
            'appointment' => $appointment,
            'canWriteNote' => $appointmentModel->hasEnded($appointment),
        ]);
    }

    public function saveNote(): void
    {
        $user = $this->requireAuth('counselor');
        $this->validateCsrf();

        $counselor = (new Counselor())->findByUserId($user['id']);
        if (!$counselor) {
            $this->flash('error', 'Profil konselor belum tersedia.');
            $this->redirect('/counselor/dashboard');
        }

        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
        $summary = trim($_POST['summary'] ?? '');
        $recommendation = trim($_POST['recommendation'] ?? '') ?: null;

        if ($summary === '') {
            $this->flash('error', 'Catatan konseling wajib diisi.');
            $this->redirect('/counselor/appointments/show?id=' . $appointmentId);
        }

        if ((new Appointment())->saveNote($appointmentId, (int) $counselor['id'], $summary, $recommendation)) {
            $this->flash('success', 'Catatan konseling berhasil disimpan.');
        } else {
            $this->flash('error', 'Catatan belum bisa disimpan. Pastikan jadwal sudah lewat.');
        }

        $this->redirect('/counselor/appointments/show?id=' . $appointmentId);
    }
}

