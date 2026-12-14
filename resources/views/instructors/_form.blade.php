
<div class="form-group">
    <label>Full Name <span class="text-danger">*</span></label>

    <input type="text"
           name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $instructor->name ?? '') }}"
           placeholder="Enter instructor full name"
           required>

    @error('name')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Email Address <span class="text-danger">*</span></label>

    <input type="email"
           name="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $instructor->email ?? '') }}"
           placeholder="Enter email address"
           required>

    @error('email')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

@if(auth()->user()->isSuperAdmin())
    <div class="form-group">
        <label>Institution <span class="text-danger">*</span></label>

        <select name="institution_id"
                class="form-control @error('institution_id') is-invalid @enderror"
                required>

            <option value="">Select Institution</option>

            @foreach($institutions as $institution)
                <option value="{{ $institution->id }}"
                    {{ old('institution_id', $instructor->institution_id ?? '') == $institution->id ? 'selected' : '' }}>
                    {{ $institution->institution_name }}
                </option>
            @endforeach

        </select>

        @error('institution_id')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>
@endif

<div class="form-group">
    <label>Password <span class="text-danger">*</span></label>

    <input type="password"
           name="password"
           class="form-control @error('password') is-invalid @enderror"
           placeholder="Enter password"
           {{ isset($instructor) ? '' : 'required' }}>

    @error('password')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror

    @if(isset($instructor))
        <small class="text-muted">
            Leave blank if you do not want to change the password.
        </small>
    @endif
</div>

<div class="form-group">
    <label>Confirm Password <span class="text-danger">*</span></label>

    <input type="password"
           name="password_confirmation"
           class="form-control"
           placeholder="Confirm password"
           {{ isset($instructor) ? '' : 'required' }}>
</div>
