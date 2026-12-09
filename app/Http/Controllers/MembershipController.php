<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use App\Models\Member;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MembershipController extends Controller
{
    public function index()
    {
        // Automatically mark expired memberships
        Membership::where('status', 'Active')
            ->whereDate('end_date', '<', today())
            ->update(['status' => 'Expired']);

        $memberships = Membership::with(['member', 'membershipPlan'])
            ->latest()
            ->get();

        return view('memberships.index', compact('memberships'));
    }

    public function create()
    {
        $members = Member::where('status', 'Active')
            ->orderBy('first_name')
            ->get();

        $plans = MembershipPlan::where('status', 'Active')
            ->orderBy('plan_name')
            ->get();

        return view('memberships.create', compact('members', 'plans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'membership_plan_id' => 'required|exists:membership_plans,id',
            'start_date' => 'required|date',
            'status' => 'required|in:Active,Cancelled',
        ]);

        $plan = MembershipPlan::findOrFail(
            $validated['membership_plan_id']
        );

        $validated['end_date'] = Carbon::parse(
            $validated['start_date']
        )->addDays($plan->duration_days)->toDateString();

        Membership::create($validated);

        return redirect()->route('memberships.index')
            ->with('success', 'Membership assigned successfully!');
    }

    public function show(Membership $membership)
    {
        $membership->load(['member', 'membershipPlan']);

        return view('memberships.show', compact('membership'));
    }

    public function edit(Membership $membership)
    {
        $members = Member::orderBy('first_name')->get();
        $plans = MembershipPlan::orderBy('plan_name')->get();

        return view('memberships.edit', compact(
            'membership',
            'members',
            'plans'
        ));
    }

    public function update(Request $request, Membership $membership)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'membership_plan_id' => 'required|exists:membership_plans,id',
            'start_date' => 'required|date',
            'status' => 'required|in:Active,Expired,Cancelled',
        ]);

        $plan = MembershipPlan::findOrFail(
            $validated['membership_plan_id']
        );

        $validated['end_date'] = Carbon::parse(
            $validated['start_date']
        )->addDays($plan->duration_days)->toDateString();

        $membership->update($validated);

        return redirect()->route('memberships.index')
            ->with('success', 'Membership updated successfully!');
    }

    public function destroy(Membership $membership)
    {
        $membership->delete();

        return redirect()->route('memberships.index')
            ->with('success', 'Membership deleted successfully!');
    }
}
