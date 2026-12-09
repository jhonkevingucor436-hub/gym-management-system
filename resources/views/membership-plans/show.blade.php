
<!DOCTYPE html>
<html>
<head>
    <title>Membership Plan Details</title>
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
        <h1>Membership Plan Details</h1>

        <div class="detail">
            <strong>Plan Name</strong>
            <span>{{ $membershipPlan->plan_name }}</span>
        </div>

        <div class="detail">
            <strong>Duration</strong>
            <span>{{ $membershipPlan->duration_days }} days</span>
        </div>

        <div class="detail">
            <strong>Price</strong>
            <span>₱{{ number_format($membershipPlan->price, 2) }}</span>
        </div>

        <div class="detail">
            <strong>Description</strong>
            <span>{{ $membershipPlan->description ?: 'No description provided.' }}</span>
        </div>

        <div class="detail">
            <strong>Status</strong>
            <span>{{ $membershipPlan->status }}</span>
        </div>

        <a href="{{ route('membership-plans.index') }}">Back to Plans</a>
    </div>
</body>
</html>
