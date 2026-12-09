
<!DOCTYPE html>
<html>
<head>
    <title>Gym Management Dashboard</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #1e40af;
            color: white;
            padding: 25px 18px;
            overflow-y: auto;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .brand-subtitle {
            font-size: 12px;
            color: #bfdbfe;
            margin-bottom: 35px;
        }

        .menu-label {
            font-size: 11px;
            color: #bfdbfe;
            text-transform: uppercase;
            margin: 20px 12px 10px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 7px;
            border-radius: 7px;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
        }

        .main {
            margin-left: 245px;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h1 {
            color: #1e40af;
            margin: 0 0 6px;
            font-size: 28px;
        }

        .header p {
            color: #64748b;
            margin: 0;
            font-size: 14px;
        }

        .date {
            background: white;
            padding: 12px 18px;
            border-radius: 8px;
            color: #1e40af;
            font-weight: bold;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .section-title {
            color: #1e293b;
            font-size: 18px;
            margin: 0 0 18px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            border-left: 4px solid #2563eb;
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .card h3 {
            color: #64748b;
            font-size: 13px;
            font-weight: normal;
            margin: 0 0 15px;
        }

        .card p {
            font-size: 28px;
            font-weight: bold;
            color: #1e40af;
            margin: 0;
            overflow-wrap: anywhere;
        }

        .card-icon {
            font-size: 23px;
            margin-bottom: 12px;
        }

        .card:nth-child(2) { border-left-color: #16a34a; }
        .card:nth-child(3) { border-left-color: #0ea5e9; }
        .card:nth-child(4) { border-left-color: #8b5cf6; }
        .card:nth-child(5) { border-left-color: #0891b2; }
        .card:nth-child(6) { border-left-color: #f59e0b; }
        .card:nth-child(7) { border-left-color: #059669; }

        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            margin-bottom: 25px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        th {
            background: #eff6ff;
            color: #1e40af;
        }

        tr:hover td {
            background: #f8fafc;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .quick-actions a {
            display: block;
            background: #eff6ff;
            color: #1e40af;
            text-decoration: none;
            padding: 18px;
            border-radius: 8px;
            font-weight: bold;
            text-align: center;
            transition: 0.2s;
        }

        .quick-actions a:hover {
            background: #dbeafe;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 30px;
        }

        @media (max-width: 1100px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 20px;
            }

            .quick-actions {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .sidebar h2 {
                margin-bottom: 10px;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .header {
                display: block;
            }

            .date {
                display: inline-block;
                margin-top: 15px;
            }

            .quick-actions {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="brand">GYM SYSTEM</div>
        <div class="brand-subtitle">Management Dashboard</div>

        <div class="menu-label">Main Menu</div>

        <a href="{{ route('dashboard') }}" class="active">
            🏠 Dashboard
        </a>

        <a href="{{ route('members.index') }}">
            👥 Members
        </a>

        <a href="{{ route('membership-plans.index') }}">
            📋 Membership Plans
        </a>

        <a href="{{ route('memberships.index') }}">
            🎫 Member Memberships
        </a>

        <a href="{{ route('attendances.index') }}">
            📅 Attendance
        </a>

        <a href="{{ route('payments.index') }}">
            💳 Payments
        </a>

        <a href="{{ route('reports.index') }}">
            📊 Reports & Analytics
        </a>

        <div class="menu-label">System</div>

        <a href="{{ route('dashboard') }}">
            ⚙️ Dashboard Overview
        </a>

    </div>

    <!-- MAIN CONTENT -->
    <div class="main">

        <div class="header">
            <div>
                <h1>Dashboard</h1>
                <p>Welcome to your Gym Management System.</p>
            </div>

            <div class="date">
                📅 {{ date('F d, Y') }}
            </div>
        </div>

        <!-- STATISTICS -->
        <h2 class="section-title">System Overview</h2>

        <div class="cards">

            <div class="card">
                <div class="card-icon">👥</div>
                <h3>Total Members</h3>
                <p>{{ $totalMembers }}</p>
            </div>

            <div class="card">
                <div class="card-icon">✅</div>
                <h3>Active Members</h3>
                <p>{{ $activeMembers }}</p>
            </div>

            <div class="card">
                <div class="card-icon">📋</div>
                <h3>Membership Plans</h3>
                <p>{{ $totalPlans }}</p>
            </div>

            <div class="card">
                <div class="card-icon">📅</div>
                <h3>Today's Attendance</h3>
                <p>{{ $todayAttendance }}</p>
            </div>

            <div class="card">
                <div class="card-icon">💰</div>
                <h3>Total Revenue</h3>
                <p>₱{{ number_format($totalRevenue, 2) }}</p>
            </div>

            <div class="card">
                <div class="card-icon">⏳</div>
                <h3>Pending Payments</h3>
                <p>{{ $pendingPayments }}</p>
            </div>

            <div class="card">
                <div class="card-icon">💵</div>
                <h3>Total Paid Payments</h3>
                <p>{{ $totalPaidPayments }}</p>
            </div>

        </div>

        <!-- QUICK ACTIONS -->
        <div class="section">

            <h2 class="section-title">Quick Actions</h2>

            <div class="quick-actions">

                <a href="{{ route('members.create') }}">
                    ➕ Add New Member
                </a>

                <a href="{{ route('attendances.create') }}">
                    📅 Record Attendance
                </a>

                <a href="{{ route('payments.create') }}">
                    💳 Add Payment
                </a>

            </div>

        </div>

        <!-- RECENT ATTENDANCE -->
        <div class="section">

            <h2 class="section-title">Recent Attendance</h2>

            <div class="table-wrap">
                <table>

                    <thead>
                        <tr>
                            <th>Member Name</th>
                            <th>Attendance Date</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($recentAttendances as $attendance)

                            <tr>
                                <td>{{ $attendance->member->full_name }}</td>
                                <td>{{ $attendance->attendance_date }}</td>
                                <td>{{ $attendance->check_in }}</td>
                                <td>{{ $attendance->check_out ?? 'Not checked out' }}</td>
                                <td>{{ $attendance->status }}</td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty">
                                    No attendance records found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>

        <div class="footer">
            Gym Management System | Dashboard
        </div>

    </div>

</body>
</html>
