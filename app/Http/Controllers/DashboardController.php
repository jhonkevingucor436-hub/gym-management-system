<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\MembershipPlan;
use App\Models\Attendance;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        // Member Statistics
        $totalMembers = Member::count();

        $activeMembers = Member::where('status', 'Active')->count();

        // Membership Statistics
        $totalPlans = MembershipPlan::count();

        // Attendance Statistics
        $todayAttendance = Attendance::whereDate(
            'attendance_date',
            today()
        )->count();

        // Payment Statistics
        $totalRevenue = Payment::where('status', 'Paid')
            ->sum('amount');

        $pendingPayments = Payment::where('status', 'Pending')
            ->count();

        $totalPaidPayments = Payment::where('status', 'Paid')
            ->count();

        // Recent Attendance
        $recentAttendances = Attendance::with('member')
            ->latest('attendance_date')
            ->latest('check_in')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalMembers',
            'activeMembers',
            'totalPlans',
            'todayAttendance',
            'totalRevenue',
            'pendingPayments',
            'totalPaidPayments',
            'recentAttendances'
        ));
    }
}
