
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Member - Gym Management System</title>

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
            max-width: 850px;
            margin: 35px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
        }

        h1 {
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            font-weight: bold;
        }

        input, select, textarea {
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
        }

        .full-width {
            grid-column: 1 / 3;
        }

        .buttons {
            margin-top: 25px;
            display: flex;
            gap: 12px;
        }

        button, .back-btn {
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .save-btn {
            background: #2563eb;
            color: white;
        }

        .back-btn {
            background: #e2e8f0;
            color: #1e293b;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>GYM MANAGEMENT SYSTEM</h2>
    </div>

    <div class="container">

        <h1>Edit Member</h1>
        <p class="subtitle">Update the information of this gym member.</p>

        <form action="{{ route('members.update', $member->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group">
                    <label>Member Code</label>
                    <input type="text" name="member_code" value="{{ old('member_code', $member->member_code) }}" required>
                    @error('member_code') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $member->email) }}" required>
                    @error('email') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $member->first_name) }}" required>
                    @error('first_name') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $member->last_name) }}" required>
                    @error('last_name') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $member->phone) }}">
                    @error('phone') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender" required>
                        <option value="Male" {{ old('gender', $member->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender', $member->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                    @error('gender') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="Active" {{ old('status', $member->status) == 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ old('status', $member->status) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group full-width">
                    <label>Address</label>
                    <textarea name="address" rows="3">{{ old('address', $member->address) }}</textarea>
                    @error('address') <span class="error">{{ $message }}</span> @enderror
                </div>

            </div>

            <div class="buttons">
                <button type="submit" class="save-btn">Update Member</button>
                <a href="{{ route('members.index') }}" class="back-btn">Cancel</a>
            </div>

        </form>

    </div>

</body>
</html>
