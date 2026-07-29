<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Counselor;
use App\Models\User;
use Throwable;

class CounselorController extends Controller
{
    public function index(): void
    {
        $this->requireAuth('admin');

        $counselorModel = new Counselor();
        $formMode = $_GET['form'] ?? '';
        $editingCounselor = null;

        if ($formMode === 'edit') {
            $editingCounselor = $counselorModel->find((int) ($_GET['id'] ?? 0));

            if (!$editingCounselor) {
                $this->flash('error', 'Konselor tidak ditemukan.');
                $this->redirect('/admin/counselors');
            }
        } elseif ($formMode !== 'create') {
            $formMode = '';
        }

        $this->view('admin/counselors', [
            'title' => 'Master Konselor',
            'counselors' => $counselorModel->all(),
            'formMode' => $formMode,
            'editingCounselor' => $editingCounselor,
        ]);
    }

    public function store(): void
    {
        $this->requireAuth('admin');
        $this->validateCsrf();

        $name = trim($_POST['name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $specialization = trim($_POST['specialization'] ?? '') ?: null;
        $bio = trim($_POST['bio'] ?? '') ?: null;

        if ($name === '' || $username === '' || strlen($password) < 6) {
            $this->flash('error', 'Nama, username, dan password minimal 6 karakter wajib diisi.');
            $this->redirect('/admin/counselors');
        }

        try {
            $db = Database::connection();
            $db->beginTransaction();
            $userId = (new User())->createCounselorUser($name, $username, $password);
            (new Counselor())->create($userId, $name, $specialization, $bio);
            $db->commit();
            $this->flash('success', 'Konselor berhasil ditambahkan.');
        } catch (Throwable) {
            if (Database::connection()->inTransaction()) {
                Database::connection()->rollBack();
            }
            $this->flash('error', 'Konselor gagal ditambahkan. Cek username.');
        }

        $this->redirect('/admin/counselors');
    }

    public function update(): void
    {
        $this->requireAuth('admin');
        $this->validateCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['display_name'] ?? '');

        if ($id < 1 || $name === '') {
            $this->flash('error', 'Data konselor belum valid.');
            $this->redirect('/admin/counselors');
        }

        (new Counselor())->update(
            $id,
            $name,
            trim($_POST['specialization'] ?? '') ?: null,
            trim($_POST['bio'] ?? '') ?: null,
            isset($_POST['is_active'])
        );
        $this->flash('success', 'Data konselor diperbarui.');
        $this->redirect('/admin/counselors');
    }

    public function deactivate(): void
    {
        $this->requireAuth('admin');
        $this->validateCsrf();
        (new Counselor())->deactivate((int) ($_POST['id'] ?? 0));
        $this->flash('success', 'Konselor dinonaktifkan.');
        $this->redirect('/admin/counselors');
    }
}
