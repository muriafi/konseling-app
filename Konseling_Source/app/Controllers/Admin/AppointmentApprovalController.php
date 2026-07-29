<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Appointment;

class AppointmentApprovalController extends Controller
{
    public function approve(): void
    {
        $user = $this->requireAuth('admin');
        $this->validateCsrf();

        $id = (int) ($_POST['appointment_id'] ?? 0);
        $note = trim($_POST['admin_note'] ?? '');

        if ((new Appointment())->approve($id, $user['id'], $note)) {
            $this->flash('success', 'Pengajuan berhasil disetujui.');
        } else {
            $this->flash('error', 'Pengajuan tidak dapat disetujui.');
        }

        $this->redirect('/admin/dashboard');
    }

    public function reject(): void
    {
        $user = $this->requireAuth('admin');
        $this->validateCsrf();

        $id = (int) ($_POST['appointment_id'] ?? 0);
        $note = trim($_POST['admin_note'] ?? '');

        if ($note === '') {
            $this->flash('error', 'Catatan penolakan wajib diisi.');
            $this->redirect('/admin/dashboard');
        }

        if ((new Appointment())->reject($id, $user['id'], $note)) {
            $this->flash('success', 'Pengajuan berhasil ditolak.');
        } else {
            $this->flash('error', 'Pengajuan tidak dapat ditolak.');
        }

        $this->redirect('/admin/dashboard');
    }

    public function cancel(): void
    {
        $user = $this->requireAuth('admin');
        $this->validateCsrf();

        $id = (int) ($_POST['appointment_id'] ?? 0);
        $clientId = (int) ($_POST['client_id'] ?? 0);
        $note = trim($_POST['admin_note'] ?? '');

        if ((new Appointment())->cancelActive($id, $user['id'], $note)) {
            $this->flash('success', 'Jadwal aktif berhasil dibatalkan. Mahasiswa dapat mengajukan jadwal baru.');
        } else {
            $this->flash('error', 'Jadwal tidak dapat dibatalkan. Pastikan statusnya masih aktif.');
        }

        $this->redirect('/counseling-history?client_id=' . $clientId);
    }
}
