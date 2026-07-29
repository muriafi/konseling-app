<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\User;
use Throwable;

class ClientController extends Controller
{
    public function index(): void
    {
        $this->requireAuth('admin');

        $clientModel = new User();
        $formMode = $_GET['form'] ?? '';
        $editingClient = null;

        if ($formMode === 'edit') {
            $editingClient = $clientModel->findClient((int) ($_GET['id'] ?? 0));

            if (!$editingClient) {
                $this->flash('error', 'Mahasiswa tidak ditemukan.');
                $this->redirect('/admin/clients');
            }
        } elseif ($formMode !== 'create') {
            $formMode = '';
        }

        $this->view('admin/clients', [
            'title' => 'Mahasiswa',
            'clients' => $clientModel->clients(),
            'formMode' => $formMode,
            'editingClient' => $editingClient,
        ]);
    }

    public function store(): void
    {
        $this->requireAuth('admin');
        $this->validateCsrf();

        $name = trim($_POST['name'] ?? '');
        $nrp = trim($_POST['nrp'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $phone = trim($_POST['phone'] ?? '') ?: null;
        $password = (string) ($_POST['password'] ?? '');

        if ($name === '' || !$this->isValidNrp($nrp) || $username === '' || strlen($password) < 6) {
            $this->flash('error', 'Nama, NRP 8 digit, username, dan password minimal 6 karakter wajib diisi.');
            $this->redirect('/admin/clients');
        }

        try {
            (new User())->createClient($name, $nrp, $username, $password, $phone);
            $this->flash('success', 'Mahasiswa berhasil ditambahkan.');
        } catch (Throwable) {
            $this->flash('error', 'Mahasiswa gagal ditambahkan. Cek NRP dan username.');
        }

        $this->redirect('/admin/clients');
    }

    public function update(): void
    {
        $this->requireAuth('admin');
        $this->validateCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $nrp = trim($_POST['nrp'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $phone = trim($_POST['phone'] ?? '') ?: null;
        $password = (string) ($_POST['password'] ?? '');

        if ($id < 1 || $name === '' || !$this->isValidNrp($nrp) || $username === '') {
            $this->flash('error', 'Data mahasiswa belum valid.');
            $this->redirect('/admin/clients');
        }

        if ($password !== '' && strlen($password) < 6) {
            $this->flash('error', 'Password baru minimal 6 karakter.');
            $this->redirect('/admin/clients?form=edit&id=' . $id);
        }

        try {
            (new User())->updateClient($id, $name, $nrp, $username, $phone, isset($_POST['is_active']), $password ?: null);
            $this->flash('success', 'Data mahasiswa diperbarui.');
        } catch (Throwable) {
            $this->flash('error', 'Mahasiswa gagal diperbarui. Cek NRP dan username.');
            $this->redirect('/admin/clients?form=edit&id=' . $id);
        }

        $this->redirect('/admin/clients');
    }

    private function isValidNrp(string $nrp): bool
    {
        return preg_match('/^\d{8}$/', $nrp) === 1;
    }
}
