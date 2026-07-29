<?php

namespace App\Controllers\Client;

use App\Core\Controller;
use App\Models\Appointment;
use App\Models\Counselor;
use App\Models\Holiday;
use DateTimeImmutable;
use Throwable;

class AppointmentController extends Controller
{
    public function create(): void
    {
        $user = $this->requireAuth('client');
        $appointment = new Appointment();
        if ($appointment->openForClient($user['id'])) {
            $this->flash('error', 'Anda masih memiliki jadwal aktif atau pengajuan.');
            $this->redirect('/client/dashboard');
        }

        $date = $_GET['date'] ?? date('Y-m-d');
        $startTime = $_GET['time'] ?? '08:00';
        $endTime = date('H:i:s', strtotime($startTime . ' +1 hour'));

        $availableCounselors = [];
        if ($this->isValidSlot($date, $startTime)) {
            $availableCounselors = (new Counselor())->availableForSlot($date, $this->normalizeTime($startTime), $endTime);
        }

        $this->view('client/appointment_form', [
            'title' => 'Ajukan Jadwal',
            'date' => $date,
            'time' => substr($startTime, 0, 5),
            'availableCounselors' => $availableCounselors,
            'isValidSlot' => $this->isValidSlot($date, $startTime),
        ]);
    }

    public function store(): void
    {
        $user = $this->requireAuth('client');
        $this->validateCsrf();

        $date = $_POST['appointment_date'] ?? '';
        $startTime = $_POST['start_time'] ?? '';
        $counselorId = (int) ($_POST['counselor_id'] ?? 0);
        $requestNote = trim($_POST['request_note'] ?? '');

        $appointment = new Appointment();
        if ($appointment->openForClient($user['id'])) {
            $this->flash('error', 'Anda masih memiliki jadwal aktif atau pengajuan.');
            $this->redirect('/client/dashboard');
        }

        if (!$this->isValidSlot($date, $startTime) || $counselorId < 1) {
            $this->flash('error', 'Tanggal, jam, atau konselor belum valid.');
            $this->redirect('/client/appointments/create');
        }

        $start = $this->normalizeTime($startTime);
        $end = date('H:i:s', strtotime($start . ' +1 hour'));
        $availableIds = array_map(
            fn (array $counselor): int => (int) $counselor['id'],
            (new Counselor())->availableForSlot($date, $start, $end)
        );

        if (!in_array($counselorId, $availableIds, true)) {
            $this->flash('error', 'Konselor tidak tersedia pada slot tersebut.');
            $this->redirect('/client/appointments/create?date=' . urlencode($date) . '&time=' . urlencode(substr($start, 0, 5)));
        }

        if ((new Holiday())->isHoliday($date, $counselorId)) {
            $this->flash('error', 'Tanggal tersebut sedang libur.');
            $this->redirect('/client/appointments/create?date=' . urlencode($date) . '&time=' . urlencode(substr($start, 0, 5)));
        }

        try {
            $appointment->createRequest($user['id'], $counselorId, $date, $start, $requestNote);
            $this->flash('success', 'Pengajuan jadwal berhasil dikirim.');
            $this->redirect('/client/dashboard');
        } catch (Throwable) {
            $this->flash('error', 'Slot sudah terisi atau data belum valid. Pilih waktu lain.');
            $this->redirect('/client/appointments/create?date=' . urlencode($date) . '&time=' . urlencode(substr($start, 0, 5)));
        }
    }

    public function show(): void
    {
        $user = $this->requireAuth('client');
        $id = (int) ($_GET['id'] ?? 0);
        $appointment = (new Appointment())->findForClient($id, $user['id']);

        if (!$appointment) {
            $this->flash('error', 'Jadwal tidak ditemukan.');
            $this->redirect('/client/dashboard');
        }

        $this->view('client/appointment_show', [
            'title' => 'Hasil Konseling',
            'appointment' => $appointment,
        ]);
    }

    private function isValidSlot(string $date, string $time): bool
    {
        $timestamp = strtotime($date . ' ' . $time);
        if (!$timestamp) {
            return false;
        }

        $day = (int) date('N', $timestamp);
        $hour = (int) date('H', $timestamp);
        $minute = (int) date('i', $timestamp);

        return $day <= 5 && $hour >= 8 && $hour <= 15 && $minute === 0
            && new DateTimeImmutable($date . ' ' . $time) > new DateTimeImmutable('now');
    }

    private function normalizeTime(string $time): string
    {
        return date('H:i:s', strtotime($time));
    }
}
