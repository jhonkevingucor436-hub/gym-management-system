
<!DOCTYPE html>
<html>
<head>
    <title>Member Memberships</title>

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
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        h2 { color: #1d4ed8; }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        a, button {
            text-decoration: none;
            border: none;
            border-radius: 6px;
            padding: 9px 14px;
            cursor: pointer;
            font-size: 14px;
        }

        .add { background: #2563eb; color: white; }
        .view { background: #0ea5e9; color: white; }
        .edit { background: #f59e0b; color: white; }
        .delete { background: #dc2626; color: white; }

        .back {
            display: inline-block;
            background: #1e40af;
            color: white;
            margin-top: 20px;
        }

        .back:hover { background: #1d4ed8; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th { background: #eff6ff; color: #1e40af; }

        .table-wrap { overflow-x: auto; }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .Active { background: #dcfce7; color: #166534; }
        .Expired { background: #fee2e2; color: #991b1b; }
        .Cancelled { background: #e2e8f0; color: #475569; }
        .Expiring { background: #fef3c7; color: #92400e; }

        .warning {
            background: #fffbeb;
            color: #92400e;
            padding: 12px;
            border: 1px solid #fde68a;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .actions { display: flex; gap: 5px; }
        .empty { text-align: center; padding: 25px; color: #64748b; }

        @media (max-width: 600px) {
            body { padding: 12px; }
            .container { padding: 15px; }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="top">
        <h2>Member Memberships</h2>

        <a href="{{ route('memberships.create') }}" class="add">
            + Assign Membership
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @php
        $expiringSoon = $memberships->filter(function ($membership) {
            return $membership->status === 'Active'
                && \Carbon\Carbon::parse($membership->end_date)->between(
                    today(),
                    today()->addDays(7)
                );
        })->count();
    @endphp

    @if($expiringSoon > 0)
        <div class="warning">
            <strong>Expiration Warning!</strong>
            There are {{ $expiringSoon }} membership(s)
            expiring within the next 7 days.
        </div>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Membership Plan</th>
                    <th>Start Date</th>
                    <th>Expiration Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($memberships as $membership)
                    @php
                        $isExpiring = $membership->status === 'Active'
                            && \Carbon\Carbon::parse($membership->end_date)->between(
                                today(),
                                today()->addDays(7)
                            );
                    @endphp

                    <tr>
                        <td>{{ $membership->member->full_name }}</td>
                        <td>{{ $membership->membershipPlan->plan_name }}</td>
                        <td>{{ $membership->start_date }}</td>
                        <td>{{ $membership->end_date }}</td>

                        <td>
                            @if($isExpiring)
                                <span class="status Expiring">Expiring Soon</span>
                            @else
                                <span class="status {{ $membership->status }}">
                                    {{ $membership->status }}
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('memberships.show', $membership->id) }}" class="view">View</a>

                                <a href="{{ route('memberships.edit', $membership->id) }}" class="edit">Edit</a>

                                <form action="{{ route('memberships.destroy', $membership->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this membership?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            No membership records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('dashboard') }}" class="back">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>
