<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Member;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('member')
            ->latest('attendance_date')
            ->get();

        return view('attendances.index', compact('attendances'));
    }

    public function create()
    {
        $members = Member::where('status', 'Active')
            ->orderBy('first_name')
            ->get();

        return view('attendances.create', compact('members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'attendance_date' => 'required|date',
            'check_in' => 'required|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after:check_in',
            'status' => 'required|in:Present,Late',
        ]);

        Attendance::create($validated);

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance recorded successfully!');
    }

    public function show(Attendance $attendance)
    {
        $attendance->load('member');

        return view('attendances.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        $members = Member::orderBy('first_name')->get();

        return view('attendances.edit', compact('attendance', 'members'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'attendance_date' => 'required|date',
            'check_in' => 'required|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after:check_in',
            'status' => 'required|in:Present,Late',
        ]);

        $attendance->update($validated);

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance updated successfully!');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance deleted successfully!');
    }
}
