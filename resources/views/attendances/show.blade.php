
<!DOCTYPE html>
<html>
<head>
    <title>Attendance Details</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f1f5f9; padding: 30px; }
        .container { max-width: 650px; margin: auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #1e40af; }
        .detail { margin-bottom: 18px; }
        .detail strong { display: block; color: #475569; margin-bottom: 5px; }
        .detail span { color: #1e293b; }
        a { display: inline-block; background: #2563eb; color: white; padding: 10px 16px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Attendance Details</h1>

        <div class="detail">
            <strong>Member Name</strong>
            <span>{{ $attendance->member->full_name }}</span>
        </div>

        <div class="detail">
            <strong>Member Code</strong>
            <span>{{ $attendance->member->member_code }}</span>
        </div>

        <div class="detail">
            <strong>Attendance Date</strong>
            <span>{{ $attendance->attendance_date }}</span>
        </div>

        <div class="detail">
            <strong>Check In</strong>
            <span>{{ $attendance->check_in }}</span>
        </div>

        <div class="detail">
            <strong>Check Out</strong>
            <span>{{ $attendance->check_out ?? 'Not checked out' }}</span>
        </div>

        <div class="detail">
            <strong>Status</strong>
            <span>{{ $attendance->status }}</span>
        </div>

        <a href="{{ route('attendances.index') }}">Back to Attendance</a>
    </div>
</body>
</html>
