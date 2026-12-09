<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Member;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('member')
            ->latest('payment_date')
            ->get();

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $members = Member::where('status', 'Active')
            ->orderBy('first_name')
            ->get();

        return view('payments.create', compact('members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:Cash,GCash,Bank Transfer',
            'status' => 'required|in:Paid,Pending',
        ]);

        Payment::create($validated);

        return redirect()->route('payments.index')
            ->with('success', 'Payment recorded successfully!');
    }

    public function show(Payment $payment)
    {
        $payment->load('member');

        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $members = Member::orderBy('first_name')->get();

        return view('payments.edit', compact('payment', 'members'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:Cash,GCash,Bank Transfer',
            'status' => 'required|in:Paid,Pending',
        ]);

        $payment->update($validated);

        return redirect()->route('payments.index')
            ->with('success', 'Payment updated successfully!');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success', 'Payment deleted successfully!');
    }
}
