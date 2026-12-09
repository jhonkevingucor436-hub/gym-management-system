
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membership Plans - Gym Management System</title>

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
            padding: 35px 40px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
            flex-wrap: wrap;
        }

        .add-btn {
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 6px;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .status {
            color: #15803d;
            font-weight: bold;
        }

        .message {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .description {
            max-width: 250px;
            overflow-wrap: anywhere;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 6px;
        }

        .back-btn:hover,
        .add-btn:hover {
            background: #1d4ed8;
        }

        @media (max-width: 600px) {
            .header {
                padding: 20px;
            }

            .container {
                padding: 25px 15px;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>GYM MANAGEMENT SYSTEM</h2>
    </div>

    <div class="container">

        <div class="top-bar">
            <div>
                <h1>Membership Plans</h1>
                <p>Manage your gym membership packages and pricing.</p>
            </div>

            <a href="{{ route('membership-plans.create') }}" class="add-btn">
                + Add Plan
            </a>
        </div>

        @if(session('success'))
            <div class="message">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Plan Name</th>
                        <th>Duration</th>
                        <th>Price</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($plans as $plan)
                        <tr>
                            <td>{{ $plan->plan_name }}</td>
                            <td>{{ $plan->duration_days }} Days</td>
                            <td>₱{{ number_format($plan->price, 2) }}</td>
                            <td class="description">{{ $plan->description ?? 'N/A' }}</td>
                            <td class="status">{{ $plan->status }}</td>
                            <td>
                                <a href="{{ route('membership-plans.show', $plan->id) }}">View</a> |
                                <a href="{{ route('membership-plans.edit', $plan->id) }}">Edit</a> |
                                <form action="{{ route('membership-plans.destroy', $plan->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this plan?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;">
                                No membership plans created yet.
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
