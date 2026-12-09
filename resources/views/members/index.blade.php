
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Management System - Members</title>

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
            background: #ffffff;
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
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .add-btn {
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 6px;
        }

        .back-btn {
            display: inline-block;
            background: #1e40af;
            color: white;
            padding: 11px 18px;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
        }

        .back-btn:hover {
            background: #1d4ed8;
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
            min-width: 800px;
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

        button {
            cursor: pointer;
            border: none;
            background: #dc2626;
            color: white;
            padding: 6px 10px;
            border-radius: 4px;
        }

        a {
            text-decoration: none;
        }

        @media (max-width: 600px) {
            .header { padding: 18px; }
            .container { padding: 18px; }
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
                <h1>Members</h1>
                <p>Manage your gym members here.</p>
            </div>

            <a href="{{ route('members.create') }}" class="add-btn">
                + Add Member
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
                        <th>Member Code</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Gender</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($members as $member)
                        <tr>
                            <td>{{ $member->member_code }}</td>
                            <td>{{ $member->full_name }}</td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->phone ?? 'N/A' }}</td>
                            <td>{{ $member->gender }}</td>
                            <td class="status">{{ $member->status }}</td>

                            <td>
                                <a href="{{ route('members.show', $member->id) }}">View</a> |

                                <a href="{{ route('members.edit', $member->id) }}">Edit</a> |

                                <form action="{{ route('members.destroy', $member->id) }}"
                                      method="POST"
                                      style="display:inline;">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this member?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;">
                                No members registered yet.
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
