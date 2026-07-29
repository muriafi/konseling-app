<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Throwable;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->guestOnly();
        $this->view('auth/login', ['title' => 'Masuk']);
    }

    public function login(): void
    {
        $this->guestOnly();
        $this->validateCsrf();

        $username = trim($_POST['username'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $user = (new User())->findByUsername($username);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $this->flash('error', 'Username atau password tidak sesuai.');
            $this->redirect('/login');
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'username' => $user['username'],
            'role' => $user['role'],
        ];
        ActivityLog::tryAttachLatestLoginToUser((int) $user['id']);

        $this->redirect($this->dashboardPath($user['role']));
    }

    public function showRegister(): void
    {
        $this->guestOnly();
        $this->view('auth/register', ['title' => 'Daftar Akun']);
    }

    public function register(): void
    {
        $this->guestOnly();
        $this->validateCsrf();

        $name = trim($_POST['name'] ?? '');
        $nrp = trim($_POST['nrp'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = (string) ($_POST['password'] ?? '');

        if ($name === '' || preg_match('/^\d{8}$/', $nrp) !== 1 || $username === '' || strlen($password) < 6) {
            $this->flash('error', 'Nama, NRP 8 digit, username, dan password minimal 6 karakter wajib diisi.');
            $this->redirect('/register');
        }

        try {
            (new User())->createClient($name, $nrp, $username, $password);
            $this->flash('success', 'Akun berhasil dibuat. Silakan masuk.');
            $this->redirect('/login');
        } catch (Throwable) {
            $this->flash('error', 'NRP atau username sudah digunakan, atau data belum valid.');
            $this->redirect('/register');
        }
    }

    public function logout(): void
    {
        $this->validateCsrf();
        $_SESSION = [];
        session_destroy();
        $this->redirect('/');
    }
}
