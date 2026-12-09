
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Attendance</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            padding: 30px;
            margin: 0;
            color: #1e293b;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            color: #1e40af;
        }

        .dashboard-btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 11px 16px;
            border-radius: 5px;
            text-decoration: none;
            margin-bottom: 15px;
        }

        .dashboard-btn:hover,
        button:hover {
            background: #1d4ed8;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
        }

        button {
            margin-top: 20px;
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .cancel-btn {
            display: inline-block;
            margin-left: 10px;
            color: #2563eb;
            text-decoration: none;
        }

        .error {
            color: red;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <a href="{{ route('dashboard') }}" class="dashboard-btn">
            ← Back to Dashboard
        </a>

        <h1>Record Attendance</h1>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if ($members->isEmpty())
            <p>No active members found. Please add an active member first.</p>
            <a href="{{ route('members.create') }}">Add Member</a>
        @else
            <form action="{{ route('attendances.store') }}" method="POST">
                @csrf

                <label>Select Member</label>
                <select name="member_id" required>
                    <option value="">-- Choose Member --</option>
                    @foreach ($members as $member)
                        <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                            {{ $member->full_name }} ({{ $member->member_code }})
                        </option>
                    @endforeach
                </select>

                <label>Attendance Date</label>
                <input type="date" name="attendance_date" value="{{ old('attendance_date', date('Y-m-d')) }}" required>

                <label>Check In</label>
                <input type="time" name="check_in" value="{{ old('check_in') }}" required>

                <label>Check Out (Optional)</label>
                <input type="time" name="check_out" value="{{ old('check_out') }}">

                <label>Status</label>
                <select name="status" required>
                    <option value="Present" {{ old('status', 'Present') == 'Present' ? 'selected' : '' }}>Present</option>
                    <option value="Late" {{ old('status') == 'Late' ? 'selected' : '' }}>Late</option>
                </select>

                <button type="submit">Save Attendance</button>
                <a href="{{ route('attendances.index') }}" class="cancel-btn">Cancel</a>
            </form>
        @endif

    </div>
</body>
</html>
