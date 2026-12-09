<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $paymentsQuery = Payment::query();

        if ($startDate) {
            $paymentsQuery->whereDate('payment_date', '>=', $startDate);
        }

        if ($endDate) {
            $paymentsQuery->whereDate('payment_date', '<=', $endDate);
        }

        $totalRevenue = (clone $paymentsQuery)
            ->where('status', 'Paid')
            ->sum('amount');

        $totalPaid = (clone $paymentsQuery)
            ->where('status', 'Paid')
            ->count();

        $pendingPayments = (clone $paymentsQuery)
            ->where('status', 'Pending')
            ->count();

        $paymentRecords = (clone $paymentsQuery)
            ->with('member')
            ->latest('payment_date')
            ->get();

        $monthlyRevenue = Payment::select(
                DB::raw('YEAR(payment_date) as year'),
                DB::raw('MONTH(payment_date) as month'),
                DB::raw('SUM(amount) as total')
            )
            ->where('status', 'Paid')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return view('reports.index', compact(
            'totalRevenue',
            'totalPaid',
            'pendingPayments',
            'paymentRecords',
            'monthlyRevenue',
            'startDate',
            'endDate'
        ));
    }
}
