<?php

use App\Controllers\Admin\ActivityLogController;
use App\Controllers\Admin\AppointmentApprovalController;
use App\Controllers\Admin\ClientController;
use App\Controllers\Admin\CounselorController;
use App\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Controllers\Admin\HolidayController;
use App\Controllers\Admin\ReportController;
use App\Controllers\AuthController;
use App\Controllers\Client\AppointmentController;
use App\Controllers\Client\DashboardController as ClientDashboardController;
use App\Controllers\Counselor\AppointmentController as CounselorAppointmentController;
use App\Controllers\Counselor\DashboardController as CounselorDashboardController;
use App\Controllers\HomeController;
use App\Controllers\CounselingHistoryController;
use App\Controllers\ProfileController;

$router->get('/', [HomeController::class, 'index']);

$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/profile', [ProfileController::class, 'edit']);
$router->post('/profile', [ProfileController::class, 'update']);
$router->get('/counseling-history', [CounselingHistoryController::class, 'show']);

$router->get('/client/dashboard', [ClientDashboardController::class, 'index']);
$router->get('/client/appointments/create', [AppointmentController::class, 'create']);
$router->post('/client/appointments', [AppointmentController::class, 'store']);
$router->get('/client/appointments/show', [AppointmentController::class, 'show']);

$router->get('/admin/dashboard', [AdminDashboardController::class, 'index']);
$router->get('/admin/clients', [ClientController::class, 'index']);
$router->post('/admin/clients', [ClientController::class, 'store']);
$router->post('/admin/clients/update', [ClientController::class, 'update']);
$router->get('/admin/activity-log', [ActivityLogController::class, 'index']);
$router->post('/admin/appointments/approve', [AppointmentApprovalController::class, 'approve']);
$router->post('/admin/appointments/reject', [AppointmentApprovalController::class, 'reject']);
$router->post('/admin/appointments/cancel', [AppointmentApprovalController::class, 'cancel']);
$router->get('/admin/counselors', [CounselorController::class, 'index']);
$router->post('/admin/counselors', [CounselorController::class, 'store']);
$router->post('/admin/counselors/update', [CounselorController::class, 'update']);
$router->post('/admin/counselors/deactivate', [CounselorController::class, 'deactivate']);
$router->get('/admin/holidays', [HolidayController::class, 'index']);
$router->post('/admin/holidays', [HolidayController::class, 'store']);
$router->post('/admin/holidays/delete', [HolidayController::class, 'destroy']);
$router->get('/admin/reports', [ReportController::class, 'index']);
$router->get('/admin/reports/export/excel', [ReportController::class, 'exportExcel']);
$router->get('/admin/reports/export/pdf', [ReportController::class, 'exportPdf']);
$router->post('/admin/reports', [ReportController::class, 'store']);
$router->post('/admin/reports/update', [ReportController::class, 'update']);

$router->get('/counselor/dashboard', [CounselorDashboardController::class, 'index']);
$router->get('/counselor/appointments/show', [CounselorAppointmentController::class, 'show']);
$router->post('/counselor/appointments/note', [CounselorAppointmentController::class, 'saveNote']);
