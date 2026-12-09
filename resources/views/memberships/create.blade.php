
<!DOCTYPE html>
<html>
<head>
    <title>Assign Membership</title>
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
        h2 { color: #1d4ed8; margin-top: 0; }
        label {
            display: block;
            margin-top: 17px;
            margin-bottom: 7px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }
        button, a {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            margin-top: 22px;
            font-size: 14px;
        }
        button { background: #2563eb; color: white; }
        a { background: #e2e8f0; color: #1e293b; }
        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
        }
        .empty {
            color: #64748b;
            margin-top: 12px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Assign Membership</h2>

    @if($errors->any())
        <div class="error">
            <strong>Please check the following:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($members->isEmpty() || $plans->isEmpty())
        <p class="empty">
            You need at least one active member and one active membership plan
            before assigning a membership.
        </p>
    @else
        <form action="{{ route('memberships.store') }}" method="POST">
            @csrf

            <label>Select Member</label>
            <select name="member_id" required>
                <option value="">-- Choose Member --</option>
                @foreach($members as $member)
                    <option value="{{ $member->id }}"
                        {{ old('member_id') == $member->id ? 'selected' : '' }}>
                        {{ $member->full_name }} ({{ $member->member_code }})
                    </option>
                @endforeach
            </select>

            <label>Select Membership Plan</label>
            <select name="membership_plan_id" required>
                <option value="">-- Choose Plan --</option>
                @foreach($plans as $plan)
                    <option value="{{ $plan->id }}"
                        {{ old('membership_plan_id') == $plan->id ? 'selected' : '' }}>
                        {{ $plan->plan_name }} -
                        ₱{{ number_format($plan->price, 2) }}
                        ({{ $plan->duration_days }} days)
                    </option>
                @endforeach
            </select>

            <label>Membership Start Date</label>
            <input type="date"
                   name="start_date"
                   value="{{ old('start_date', date('Y-m-d')) }}"
                   required>

            <label>Status</label>
            <select name="status" required>
                <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Cancelled" {{ old('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>

            <br>

            <button type="submit">Assign Membership</button>
            <a href="{{ route('memberships.index') }}">Cancel</a>
        </form>
    @endif

</div>

</body>
</html>
