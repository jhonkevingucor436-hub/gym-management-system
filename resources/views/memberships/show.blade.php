
<!DOCTYPE html>
<html>
<head>
    <title>Membership Details</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }
        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }
        h2 { color: #1d4ed8; }
        .detail {
            padding: 13px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .detail strong {
            display: inline-block;
            width: 180px;
            color: #475569;
        }
        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .Active { background: #dcfce7; color: #166534; }
        .Expired { background: #fee2e2; color: #991b1b; }
        .Cancelled { background: #e2e8f0; color: #475569; }
        a {
            display: inline-block;
            margin-top: 22px;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            background: #2563eb;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Membership Details</h2>

    <div class="detail">
        <strong>Member:</strong>
        {{ $membership->member->full_name }}
    </div>

    <div class="detail">
        <strong>Member Code:</strong>
        {{ $membership->member->member_code }}
    </div>

    <div class="detail">
        <strong>Membership Plan:</strong>
        {{ $membership->membershipPlan->plan_name }}
    </div>

    <div class="detail">
        <strong>Plan Price:</strong>
        ₱{{ number_format($membership->membershipPlan->price, 2) }}
    </div>

    <div class="detail">
        <strong>Duration:</strong>
        {{ $membership->membershipPlan->duration_days }} days
    </div>

    <div class="detail">
        <strong>Start Date:</strong>
        {{ $membership->start_date }}
    </div>

    <div class="detail">
        <strong>Expiration Date:</strong>
        {{ $membership->end_date }}
    </div>

    <div class="detail">
        <strong>Status:</strong>
        <span class="status {{ $membership->status }}">
            {{ $membership->status }}
        </span>
    </div>

    <a href="{{ route('memberships.index') }}">← Back to Memberships</a>

</div>

</body>
</html>
