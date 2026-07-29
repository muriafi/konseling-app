<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class ProfileController extends Controller
{
    public function edit(): void
    {
        $user = $this->requireAuth();
        $freshUser = (new User())->find($user['id']);

        $this->view('profile/edit', [
            'title' => 'Profile',
            'user' => $freshUser ?: $user,
        ]);
    }

    public function update(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();

        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');

        if ($name === '') {
            $this->flash('error', 'Nama wajib diisi.');
            $this->redirect('/profile');
        }

        if ($password !== '' && strlen($password) < 6) {
            $this->flash('error', 'Password baru minimal 6 karakter.');
            $this->redirect('/profile');
        }

        if ($password !== '' && $password !== $passwordConfirmation) {
            $this->flash('error', 'Konfirmasi password belum sama.');
            $this->redirect('/profile');
        }

        if ($phone !== '' && !preg_match('/^[0-9+() .-]{6,30}$/', $phone)) {
            $this->flash('error', 'Nomor telepon belum valid.');
            $this->redirect('/profile');
        }

        (new User())->updateProfile($user['id'], $name, $phone ?: null, $password ?: null);
        $_SESSION['user']['name'] = $name;

        $this->flash('success', 'Profile berhasil diperbarui.');
        $this->redirect('/profile');
    }
}
