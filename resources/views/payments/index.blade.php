
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Management</title>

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
            padding: 30px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 11px 16px;
            text-decoration: none;
            border-radius: 6px;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .table-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #dbeafe;
            color: #1e40af;
        }

        .action {
            color: #2563eb;
            text-decoration: none;
            margin-right: 8px;
        }

        .delete {
            background: #dc2626;
            color: white;
            padding: 7px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .empty {
            text-align: center;
            color: #64748b;
        }

        .back-btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 11px 16px;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
        }

        .back-btn:hover {
            background: #1d4ed8;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px 15px;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>GYM MANAGEMENT SYSTEM</h2>
        <p>Payment Management</p>
    </div>

    <div class="container">

        <div class="top">
            <h1>Payment Records</h1>
            <a href="{{ route('payments.create') }}" class="btn">
                + Record Payment
            </a>
        </div>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Amount</th>
                        <th>Payment Date</th>
                        <th>Payment Method</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td>{{ $payment->member->full_name }}</td>
                            <td>₱{{ number_format($payment->amount, 2) }}</td>
                            <td>{{ $payment->payment_date }}</td>
                            <td>{{ $payment->payment_method }}</td>
                            <td>{{ $payment->status }}</td>
                            <td>
                                <a class="action" href="{{ route('payments.show', $payment->id) }}">View</a>
                                <a class="action" href="{{ route('payments.edit', $payment->id) }}">Edit</a>

                                <form action="{{ route('payments.destroy', $payment->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete"
                                        onclick="return confirm('Delete this payment?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                No payment records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('dashboard') }}" class="back-btn">
            ← Back to Dashboard
        </a>

    </div>

</body>
</html>
