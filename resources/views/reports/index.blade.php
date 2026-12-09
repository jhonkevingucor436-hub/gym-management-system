
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics</title>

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

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .card h3 {
            color: #64748b;
            font-size: 14px;
            margin-top: 0;
        }

        .card p {
            font-size: 28px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 0;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            min-width: 600px;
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

        .filter {
            display: flex;
            gap: 12px;
            align-items: end;
            flex-wrap: wrap;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input {
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        .btn {
            background: #2563eb;
            color: white;
            padding: 11px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background: #1d4ed8;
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
            border-radius: 6px;
            text-decoration: none;
            margin-top: 5px;
        }

        .back-btn:hover {
            background: #1d4ed8;
        }

        @media (max-width: 800px) {
            .cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px 15px;
            }

            .header {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>GYM MANAGEMENT SYSTEM</h2>
        <p>Reports & Analytics</p>
    </div>

    <div class="container">

        <h1>Reports Dashboard</h1>

        <div class="section">
            <h2>Filter Payment Records</h2>

            <form action="{{ route('reports.index') }}" method="GET" class="filter">
                <div>
                    <label>Start Date</label>
                    <input type="date" name="start_date" value="{{ $startDate }}">
                </div>

                <div>
                    <label>End Date</label>
                    <input type="date" name="end_date" value="{{ $endDate }}">
                </div>

                <button type="submit" class="btn">Apply Filter</button>

                <a href="{{ route('reports.index') }}" class="btn">Reset</a>
            </form>
        </div>

        <div class="cards">

            <div class="card">
                <h3>Total Revenue (Paid Only)</h3>
                <p>₱{{ number_format($totalRevenue, 2) }}</p>
            </div>

            <div class="card">
                <h3>Total Paid Payments</h3>
                <p>{{ $totalPaid }}</p>
            </div>

            <div class="card">
                <h3>Pending Payments</h3>
                <p>{{ $pendingPayments }}</p>
            </div>

        </div>

        <div class="section">
            <h2>Monthly Revenue Summary</h2>

            <table>
                <thead>
                    <tr>
                        <th>Year</th>
                        <th>Month</th>
                        <th>Total Revenue</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($monthlyRevenue as $revenue)
                        <tr>
                            <td>{{ $revenue->year }}</td>
                            <td>{{ date('F', mktime(0, 0, 0, $revenue->month, 1)) }}</td>
                            <td>₱{{ number_format($revenue->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty">
                                No revenue records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="section">
            <h2>Payment History</h2>

            <table>
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Amount</th>
                        <th>Payment Date</th>
                        <th>Method</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($paymentRecords as $payment)
                        <tr>
                            <td>{{ $payment->member->full_name }}</td>
                            <td>₱{{ number_format($payment->amount, 2) }}</td>
                            <td>{{ $payment->payment_date }}</td>
                            <td>{{ $payment->payment_method }}</td>
                            <td>{{ $payment->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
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
