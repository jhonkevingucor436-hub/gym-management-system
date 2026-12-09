
<!DOCTYPE html>
<html>
<head>
    <title>Edit Attendance</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f1f5f9; padding: 30px; }
        .container { max-width: 650px; margin: auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #1e40af; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; }
        button { margin-top: 20px; background: #2563eb; color: white; padding: 12px 20px; border: none; border-radius: 5px; cursor: pointer; }
        a { margin-left: 10px; color: #2563eb; text-decoration: none; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Attendance</h1>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('attendances.update', $attendance->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Select Member</label>
            <select name="member_id" required>
                @foreach ($members as $member)
                    <option value="{{ $member->id }}"
                        {{ old('member_id', $attendance->member_id) == $member->id ? 'selected' : '' }}>
                        {{ $member->full_name }} ({{ $member->member_code }})
                    </option>
                @endforeach
            </select>

            <label>Attendance Date</label>
            <input type="date" name="attendance_date"
                value="{{ old('attendance_date', $attendance->attendance_date) }}" required>

            <label>Check In</label>
            <input type="time" name="check_in"
                value="{{ old('check_in', $attendance->check_in) }}" required>

            <label>Check Out</label>
            <input type="time" name="check_out"
                value="{{ old('check_out', $attendance->check_out) }}">

            <label>Status</label>
            <select name="status" required>
                <option value="Present" {{ old('status', $attendance->status) == 'Present' ? 'selected' : '' }}>Present</option>
                <option value="Late" {{ old('status', $attendance->status) == 'Late' ? 'selected' : '' }}>Late</option>
            </select>

            <button type="submit">Update Attendance</button>
            <a href="{{ route('attendances.index') }}">Cancel</a>
        </form>
    </div>
</body>
</html>
