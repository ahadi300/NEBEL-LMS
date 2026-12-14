
<div class="form-group">
    <label>Institution Name *</label>
    <input type="text" name="institution_name"
           class="form-control"
           value="{{ old('institution_name', $institution->institution_name ?? '') }}"
           required>
    @error('institution_name')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label>Institution Code *</label>
    <input type="text" name="institution_code"
           class="form-control"
           value="{{ old('institution_code', $institution->institution_code ?? '') }}"
           required>
    @error('institution_code')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label>Institution Type</label>
    <select name="institution_type" class="form-control">
        <option value="">Select Type</option>

        @foreach(['School', 'College', 'University', 'Training Centre', 'Individual Tutor'] as $type)
            <option value="{{ $type }}"
                @selected(old('institution_type', $institution->institution_type ?? '') == $type)>
                {{ $type }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>Email</label>
    <input type="email" name="email" class="form-control"
           value="{{ old('email', $institution->email ?? '') }}">
    @error('email')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label>Phone Number</label>
    <input type="text" name="phone" class="form-control"
           value="{{ old('phone', $institution->phone ?? '') }}">
</div>

<div class="form-group">
    <label>Address</label>
    <input type="text" name="address" class="form-control"
           value="{{ old('address', $institution->address ?? '') }}">
</div>

<div class="form-group">
    <label>Logo Path (Optional)</label>
    <input type="text" name="logo" class="form-control"
           value="{{ old('logo', $institution->logo ?? '') }}">
</div>

<button type="submit" class="btn btn-primary">
    <i class="fas fa-save"></i> Save Institution
</button>

<a href="{{ route('institutions.index') }}" class="btn btn-secondary">
    Cancel
</a>
