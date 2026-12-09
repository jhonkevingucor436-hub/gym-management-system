
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Details - Gym Management System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        .header {
            background: white;
            padding: 20px 40px;
            border-bottom: 3px solid #2563eb;
        }

        .header h2 {
            color: #2563eb;
        }

        .container {
            max-width: 800px;
            margin: 35px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
        }

        h1 {
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .detail {
            padding: 15px;
            background: #eff6ff;
            border-radius: 6px;
        }

        .detail label {
            display: block;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .detail p {
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .full-width {
            grid-column: 1 / 3;
        }

        .buttons {
            margin-top: 25px;
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
        }

        .edit-btn {
            background: #2563eb;
        }

        .back-btn {
            background: #64748b;
        }

        @media (max-width: 600px) {
            .details-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>GYM MANAGEMENT SYSTEM</h2>
    </div>

    <div class="container">

        <h1>Member Details</h1>
        <p class="subtitle">Complete information about this gym member.</p>

        <div class="details-grid">

            <div class="detail">
                <label>Member Code</label>
                <p>{{ $member->member_code }}</p>
            </div>

            <div class="detail">
                <label>Full Name</label>
                <p>{{ $member->full_name }}</p>
            </div>

            <div class="detail">
                <label>Email Address</label>
                <p>{{ $member->email }}</p>
            </div>

            <div class="detail">
                <label>Phone Number</label>
                <p>{{ $member->phone ?? 'N/A' }}</p>
            </div>

            <div class="detail">
                <label>Gender</label>
                <p>{{ $member->gender }}</p>
            </div>

            <div class="detail">
                <label>Status</label>
                <p>{{ $member->status }}</p>
            </div>

            <div class="detail full-width">
                <label>Address</label>
                <p>{{ $member->address ?? 'N/A' }}</p>
            </div>

            <div class="detail">
                <label>Date Registered</label>
                <p>{{ $member->created_at->format('F d, Y') }}</p>
            </div>

            <div class="detail">
                <label>Last Updated</label>
                <p>{{ $member->updated_at->format('F d, Y') }}</p>
            </div>

        </div>

        <div class="buttons">
            <a href="{{ route('members.edit', $member->id) }}" class="btn edit-btn">Edit Member</a>
            <a href="{{ route('members.index') }}" class="btn back-btn">Back to Members</a>
        </div>

    </div>

</body>
</html>
