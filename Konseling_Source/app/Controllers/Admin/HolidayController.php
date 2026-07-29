<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Counselor;
use App\Models\Holiday;
use Throwable;

class HolidayController extends Controller
{
    public function index(): void
    {
        $this->requireAuth('admin');
        $this->view('admin/holidays', [
            'title' => 'Hari Libur',
            'holidays' => (new Holiday())->all(),
            'counselors' => (new Counselor())->allActive(),
        ]);
    }

    public function store(): void
    {
        $user = $this->requireAuth('admin');
        $this->validateCsrf();

        $date = $_POST['holiday_date'] ?? '';
        $title = trim($_POST['title'] ?? '');
        $counselorId = ($_POST['counselor_id'] ?? '') === '' ? null : (int) $_POST['counselor_id'];

        if (!$date || $title === '') {
            $this->flash('error', 'Tanggal dan judul libur wajib diisi.');
            $this->redirect('/admin/holidays');
        }

        try {
            (new Holiday())->create($counselorId, $date, $title, trim($_POST['description'] ?? '') ?: null, $user['id']);
            $this->flash('success', 'Hari libur berhasil disimpan.');
        } catch (Throwable) {
            $this->flash('error', 'Hari libur sudah ada atau data belum valid.');
        }

        $this->redirect('/admin/holidays');
    }

    public function destroy(): void
    {
        $this->requireAuth('admin');
        $this->validateCsrf();
        (new Holiday())->delete((int) ($_POST['id'] ?? 0));
        $this->flash('success', 'Hari libur dihapus.');
        $this->redirect('/admin/holidays');
    }
}

