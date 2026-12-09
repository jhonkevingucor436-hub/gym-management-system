
<!DOCTYPE html>
<html>
<head>
    <title>Payment Details</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f1f5f9; color: #1e293b; }
        .header { background: #1e40af; color: white; padding: 22px 30px; }
        .container { max-width: 650px; margin: 35px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .detail { padding: 14px 0; border-bottom: 1px solid #e2e8f0; }
        .detail strong { display: inline-block; width: 180px; color: #475569; }
        .btn { display: inline-block; background: #2563eb; color: white; padding: 10px 16px; text-decoration: none; border-radius: 6px; margin-top: 20px; }
        .back { color: #2563eb; text-decoration: none; }
    </style>
</head>
<body>

    <div class="header">
        <h2>GYM MANAGEMENT SYSTEM</h2>
        <p>Payment Details</p>
    </div>

    <div class="container">
        <h1>Payment Information</h1>

        <div class="detail">
            <strong>Member Code:</strong>
            {{ $payment->member->member_code }}
        </div>

        <div class="detail">
            <strong>Member Name:</strong>
            {{ $payment->member->full_name }}
        </div>

        <div class="detail">
            <strong>Amount:</strong>
            ₱{{ number_format($payment->amount, 2) }}
        </div>

        <div class="detail">
            <strong>Payment Date:</strong>
            {{ $payment->payment_date }}
        </div>

        <div class="detail">
            <strong>Payment Method:</strong>
            {{ $payment->payment_method }}
        </div>

        <div class="detail">
            <strong>Status:</strong>
            {{ $payment->status }}
        </div>

        <a href="{{ route('payments.edit', $payment->id) }}" class="btn">Edit Payment</a>

        <p><a class="back" href="{{ route('payments.index') }}">← Back to Payments</a></p>
    </div>

</body>
</html>
