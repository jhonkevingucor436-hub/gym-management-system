
<!DOCTYPE html>
<html>
<head>
    <title>Edit Membership Plan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f1f5f9; padding: 30px; }
        .container { max-width: 650px; margin: auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #1e40af; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; }
        button { margin-top: 20px; background: #2563eb; color: white; padding: 12px 20px; border: none; border-radius: 5px; cursor: pointer; }
        a { margin-left: 10px; color: #2563eb; text-decoration: none; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Membership Plan</h1>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('membership-plans.update', $membershipPlan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Plan Name</label>
            <input type="text" name="plan_name" value="{{ old('plan_name', $membershipPlan->plan_name) }}" required>

            <label>Duration (Days)</label>
            <input type="number" name="duration_days" value="{{ old('duration_days', $membershipPlan->duration_days) }}" min="1" required>

            <label>Price (₱)</label>
            <input type="number" name="price" value="{{ old('price', $membershipPlan->price) }}" min="0" step="0.01" required>

            <label>Description</label>
            <textarea name="description" rows="4">{{ old('description', $membershipPlan->description) }}</textarea>

            <label>Status</label>
            <select name="status" required>
                <option value="Active" {{ old('status', $membershipPlan->status) == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ old('status', $membershipPlan->status) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>

            <button type="submit">Update Plan</button>
            <a href="{{ route('membership-plans.index') }}">Cancel</a>
        </form>
    </div>
</body>
</html>
