
<div class="card-body">

    <div class="form-group">
        <label>Full Name</label>
        <input type="text"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $user->name ?? '') }}"
               required>

        @error('name')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label>Email Address</label>
        <input type="email"
               name="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $user->email ?? '') }}"
               required>

        @error('email')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label>User Role</label>
        <select name="role" class="form-control" required>
            <option value="">-- Select Role --</option>

            <option value="institution_admin"
                {{ old('role', $user->role ?? '') == 'institution_admin' ? 'selected' : '' }}>
                Institution Admin
            </option>

            <option value="instructor"
                {{ old('role', $user->role ?? '') == 'instructor' ? 'selected' : '' }}>
                Instructor
            </option>

            <option value="student"
                {{ old('role', $user->role ?? '') == 'student' ? 'selected' : '' }}>
                Student
            </option>
        </select>

        @error('role')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label>Institution</label>
        <select name="institution_id" class="form-control" required>
            <option value="">-- Select Institution --</option>

            @foreach($institutions as $institution)
                <option value="{{ $institution->id }}"
                    {{ old('institution_id', $user->institution_id ?? '') == $institution->id ? 'selected' : '' }}>
                    {{ $institution->institution_name }}
                </option>
            @endforeach
        </select>

        @error('institution_id')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <hr>

    <p class="text-muted">
        Leave password fields empty if you do not want to change the password.
    </p>

    <div class="form-group">
        <label>New Password</label>
        <input type="password"
               name="password"
               class="form-control"
               placeholder="Enter new password">
        @error('password')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label>Confirm New Password</label>
        <input type="password"
               name="password_confirmation"
               class="form-control"
               placeholder="Confirm new password">
    </div>

</div>

<div class="card-footer">

    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> Save Changes
    </button>

    <a href="{{ route('users.index') }}" class="btn btn-secondary">
        Cancel
    </a>

</div>
