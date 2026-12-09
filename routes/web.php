
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MembershipPlanController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\MembershipController;

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('members', MemberController::class);

Route::resource('membership-plans', MembershipPlanController::class)
    ->parameters(['membership-plans' => 'membershipPlan']);

Route::resource('attendances', AttendanceController::class);

Route::resource('payments', PaymentController::class);

Route::resource('memberships', MembershipController::class);

Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');
