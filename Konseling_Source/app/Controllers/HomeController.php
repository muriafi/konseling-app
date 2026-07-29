<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\AppSetting;
use Throwable;

class HomeController extends Controller
{
    public function index(): void
    {
        $csEmail = 'cs@example.com';
        try {
            $csEmail = (new AppSetting())->value('cs_email', $csEmail);
        } catch (Throwable) {
            $csEmail = 'cs@example.com';
        }

        $this->view('home', [
            'title' => 'Konseling',
            'csEmail' => $csEmail,
        ]);
    }
}
