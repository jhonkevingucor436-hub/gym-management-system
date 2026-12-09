
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Payment</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .header {
            background: #1e40af;
            color: white;
            padding: 22px 30px;
        }

        .container {
            max-width: 650px;
            margin: 35px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .dashboard-btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 11px 16px;
            border-radius: 6px;
            text-decoration: none;
            margin-bottom: 15px;
        }

        .dashboard-btn:hover {
            background: #1d4ed8;
        }

        label {
            display: block;
            margin-top: 16px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        .btn {
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 22px;
        }

        .btn:hover { background: #1d4ed8; }

        .back {
            color: #2563eb;
            text-decoration: none;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
        }

        @media (max-width: 700px) {
            .container {
                margin: 20px 15px;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>GYM MANAGEMENT SYSTEM</h2>
        <p>Record New Payment</p>
    </div>

    <div class="container">

        <a href="{{ route('dashboard') }}" class="dashboard-btn">
            ← Back to Dashboard
        </a>

        <h1>Payment Information</h1>

        @if ($errors->any())
            <div class="alert">
                Please correct the following errors:
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($members->isEmpty())
            <p>No active members found. Please add an active member first.</p>
            <a class="back" href="{{ route('members.create') }}">Add Member</a>
        @else
            <form action="{{ route('payments.store') }}" method="POST">
                @csrf

                <label>Member</label>
                <select name="member_id" required>
                    <option value="">Select Member</option>
                    @foreach ($members as $member)
                        <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                            {{ $member->member_code }} - {{ $member->full_name }}
                        </option>
                    @endforeach
                </select>

                <label>Payment Amount (₱)</label>
                <input type="number" name="amount" step="0.01" min="0.01" value="{{ old('amount') }}" required>

                <label>Payment Date</label>
                <input type="date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required>

                <label>Payment Method</label>
                <select name="payment_method" required>
                    <option value="">Select Payment Method</option>
                    <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash</option>
                    <option value="GCash" {{ old('payment_method') == 'GCash' ? 'selected' : '' }}>GCash</option>
                    <option value="Bank Transfer" {{ old('payment_method') == 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                </select>

                <label>Payment Status</label>
                <select name="status" required>
                    <option value="Paid" {{ old('status', 'Paid') == 'Paid' ? 'selected' : '' }}>Paid</option>
                    <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                </select>

                <button type="submit" class="btn">Save Payment</button>
            </form>
        @endif

        <p>
            <a class="back" href="{{ route('payments.index') }}">← Back to Payments</a>
        </p>

    </div>

</body>
</html>
