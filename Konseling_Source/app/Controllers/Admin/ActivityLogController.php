<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index(): void
    {
        $this->requireAuth('admin');

        $this->view('admin/activity_log', [
            'title' => 'Log Activity',
            'logs' => (new ActivityLog())->all(),
        ]);
    }
}

