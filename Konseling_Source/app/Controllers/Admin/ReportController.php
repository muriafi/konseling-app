<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Appointment;
use App\Models\Counselor;
use App\Models\User;
use Throwable;

class ReportController extends Controller
{
    private const STATUSES = ['pending', 'active', 'rejected', 'completed', 'expired', 'cancelled'];

    public function index(): void
    {
        $this->requireAuth('admin');

        $appointments = new Appointment();
        $appointments->expirePastAppointments();
        $statusCounts = $appointments->statusCounts();
        $formMode = $_GET['form'] ?? '';
        $editingAppointment = null;

        if ($formMode === 'edit') {
            $editingAppointment = $appointments->findForReport((int) ($_GET['id'] ?? 0));

            if (!$editingAppointment) {
                $this->flash('error', 'Jadwal tidak ditemukan.');
                $this->redirect('/admin/reports');
            }
        } elseif ($formMode !== 'create') {
            $formMode = '';
        }

        $this->view('admin/reports', [
            'title' => 'Jadwal Konseling',
            'summary' => [
                'registered' => (new User())->clientCount(),
                'pending' => $statusCounts['pending'],
                'completed' => $statusCounts['completed'],
                'cancelled' => $statusCounts['cancelled'],
            ],
            'appointments' => $appointments->allForReport(),
            'clients' => (new User())->clients(),
            'counselors' => (new Counselor())->all(),
            'statuses' => self::STATUSES,
            'formMode' => $formMode,
            'editingAppointment' => $editingAppointment,
        ]);
    }

    public function store(): void
    {
        $this->requireAuth('admin');
        $this->validateCsrf();

        [$clientId, $counselorId, $date, $startTime, $status] = $this->validatedInput();

        try {
            (new Appointment())->createDirect($clientId, $counselorId, $date, $startTime, $status);
            $this->flash('success', 'Jadwal berhasil ditambahkan.');
        } catch (Throwable) {
            $this->flash('error', 'Jadwal gagal ditambahkan. Cek pilihan mahasiswa, konselor, dan slot waktu.');
        }

        $this->redirect('/admin/reports');
    }

    public function update(): void
    {
        $this->requireAuth('admin');
        $this->validateCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        if ($id < 1) {
            $this->flash('error', 'Jadwal tidak ditemukan.');
            $this->redirect('/admin/reports');
        }

        [$clientId, $counselorId, $date, $startTime, $status] = $this->validatedInput($id);

        try {
            (new Appointment())->updateDirect($id, $clientId, $counselorId, $date, $startTime, $status);
            $this->flash('success', 'Jadwal berhasil diperbarui.');
        } catch (Throwable) {
            $this->flash('error', 'Jadwal gagal diperbarui. Cek pilihan mahasiswa, konselor, dan slot waktu.');
            $this->redirect('/admin/reports?form=edit&id=' . $id);
        }

        $this->redirect('/admin/reports');
    }

    public function exportExcel(): void
    {
        $this->requireAuth('admin');

        $appointments = (new Appointment())->allForReport();

        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="laporan-jadwal-konseling.xls"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo "\xEF\xBB\xBF";
        echo '<table border="1">';
        echo '<thead><tr>';
        foreach (['Tanggal', 'Jam', 'NRP', 'Nama Mahasiswa', 'Nama Konselor', 'Status'] as $heading) {
            echo '<th>' . $this->html($heading) . '</th>';
        }
        echo '</tr></thead><tbody>';

        foreach ($appointments as $appointment) {
            echo '<tr>';
            echo '<td>' . $this->html(format_date($appointment['appointment_date'])) . '</td>';
            echo '<td>' . $this->html(format_time($appointment['start_time']) . '-' . format_time($appointment['end_time'])) . '</td>';
            echo '<td style="mso-number-format:\@">' . $this->html($appointment['client_nrp'] ?: '-') . '</td>';
            echo '<td>' . $this->html($appointment['client_name']) . '</td>';
            echo '<td>' . $this->html($appointment['counselor_name']) . '</td>';
            echo '<td>' . $this->html($appointment['status']) . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
        exit;
    }

    public function exportPdf(): void
    {
        $this->requireAuth('admin');

        $appointments = (new Appointment())->allForReport();
        $lines = ['Laporan Jadwal Konseling', 'Dicetak: ' . date('d M Y H:i'), ''];
        $lines[] = 'Tanggal      Jam          NRP       Mahasiswa                 Konselor                  Status';
        $lines[] = str_repeat('-', 94);

        foreach ($appointments as $appointment) {
            $lines[] = sprintf(
                '%-12s %-12s %-9s %-25s %-25s %-10s',
                format_date($appointment['appointment_date']),
                format_time($appointment['start_time']) . '-' . format_time($appointment['end_time']),
                $appointment['client_nrp'] ?: '-',
                $this->fitPdfText($appointment['client_name'], 25),
                $this->fitPdfText($appointment['counselor_name'], 25),
                $appointment['status']
            );
        }

        if (!$appointments) {
            $lines[] = 'Belum ada jadwal tercatat.';
        }

        $pdf = $this->buildTextPdf($lines);

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="laporan-jadwal-konseling.pdf"');
        header('Content-Length: ' . strlen($pdf));
        echo $pdf;
        exit;
    }

    private function validatedInput(int $appointmentId = 0): array
    {
        $clientId = (int) ($_POST['client_id'] ?? 0);
        $counselorId = (int) ($_POST['counselor_id'] ?? 0);
        $date = $_POST['appointment_date'] ?? '';
        $startTime = $_POST['start_time'] ?? '';
        $status = $_POST['status'] ?? '';

        if (
            $appointmentId < 0 ||
            $clientId < 1 ||
            $counselorId < 1 ||
            !$this->isValidDate($date) ||
            !$this->isValidTime($startTime) ||
            !in_array($status, self::STATUSES, true)
        ) {
            $this->flash('error', 'Data jadwal belum valid.');
            $this->redirect($appointmentId > 0 ? '/admin/reports?form=edit&id=' . $appointmentId : '/admin/reports?form=create');
        }

        return [$clientId, $counselorId, $date, date('H:i:s', strtotime($startTime)), $status];
    }

    private function isValidDate(string $date): bool
    {
        $parts = explode('-', $date);
        return count($parts) === 3 && checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0]);
    }

    private function isValidTime(string $time): bool
    {
        $timestamp = strtotime($time);
        if ($timestamp === false) {
            return false;
        }

        $hour = (int) date('H', $timestamp);
        return date('i', $timestamp) === '00' && $hour >= 8 && $hour <= 15;
    }

    private function html(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    private function fitPdfText(?string $value, int $length): string
    {
        $value = preg_replace('/\s+/', ' ', trim((string) $value));
        if (strlen($value) <= $length) {
            return $value;
        }

        return substr($value, 0, $length - 1) . '.';
    }

    private function buildTextPdf(array $lines): string
    {
        $pages = array_chunk($lines, 36);
        $objects = [];
        $pageObjectNumbers = [];

        foreach ($pages as $index => $pageLines) {
            $content = "BT\n/F1 10 Tf\n50 550 Td\n14 TL\n";
            foreach ($pageLines as $line) {
                $content .= '(' . $this->escapePdfText($line) . ") Tj\nT*\n";
            }
            $content .= "ET\n";

            $contentObjectNumber = 4 + ($index * 2);
            $pageObjectNumber = $contentObjectNumber + 1;
            $objects[$contentObjectNumber] = "<< /Length " . strlen($content) . " >>\nstream\n" . $content . "endstream";
            $objects[$pageObjectNumber] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 842 595] /Resources << /Font << /F1 3 0 R >> >> /Contents {$contentObjectNumber} 0 R >>";
            $pageObjectNumbers[] = $pageObjectNumber;
        }

        $kids = implode(' ', array_map(fn (int $number): string => $number . ' 0 R', $pageObjectNumbers));
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = "<< /Type /Pages /Kids [{$kids}] /Count " . count($pageObjectNumbers) . ' >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Courier >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $number => $body) {
            $offsets[$number] = strlen($pdf);
            $pdf .= "{$number} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }

    private function escapePdfText(string $value): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $value);
    }
}
