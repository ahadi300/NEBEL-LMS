
<div class="card-body">

    @if(auth()->user()->isSuperAdmin())
        <div class="form-group">
            <label for="institution_id">Institution <span class="text-danger">*</span></label>

            <select name="institution_id" id="institution_id"
                    class="form-control @error('institution_id') is-invalid @enderror"
                    required>
                <option value="">Select Institution</option>

                @foreach($institutions as $institution)
                    <option value="{{ $institution->id }}"
                        {{ old('institution_id', isset($student) ? $student->institution_id : '') == $institution->id ? 'selected' : '' }}>
                        {{ $institution->institution_name }}
                    </option>
                @endforeach
            </select>

            @error('institution_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    @endif

    <div class="row">

        <div class="col-md-4">
            <div class="form-group">
                <label>Admission Number *</label>
                <input type="text" name="admission_number"
                       class="form-control"
                       value="{{ old('admission_number', $student->admission_number ?? '') }}"
                       required>
                @error('admission_number')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label>First Name *</label>
                <input type="text" name="first_name"
                       class="form-control"
                       value="{{ old('first_name', $student->first_name ?? '') }}"
                       required>
                @error('first_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label>Middle Name</label>
                <input type="text" name="middle_name"
                       class="form-control"
                       value="{{ old('middle_name', $student->middle_name ?? '') }}">
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label>Last Name *</label>
                <input type="text" name="last_name"
                       class="form-control"
                       value="{{ old('last_name', $student->last_name ?? '') }}"
                       required>
                @error('last_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label>Gender</label>
                <select name="gender" class="form-control">
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender', $student->gender ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $student->gender ?? '') == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="date_of_birth"
                       class="form-control"
                       value="{{ old('date_of_birth', isset($student) && $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}">
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email"
                       class="form-control"
                       value="{{ old('email', $student->email ?? '') }}">
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone"
                       class="form-control"
                       value="{{ old('phone', $student->phone ?? '') }}">
            </div>
        </div>

        <div class="col-md-12">
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" class="form-control" rows="2">{{ old('address', $student->address ?? '') }}</textarea>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Class / Course</label>
                <input type="text" name="class_name"
                       class="form-control"
                       value="{{ old('class_name', $student->class_name ?? '') }}">
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Status *</label>
                <select name="status" class="form-control" required>
                    <option value="active" {{ old('status', $student->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $student->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Guardian Name</label>
                <input type="text" name="guardian_name"
                       class="form-control"
                       value="{{ old('guardian_name', $student->guardian_name ?? '') }}">
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Guardian Phone</label>
                <input type="text" name="guardian_phone"
                       class="form-control"
                       value="{{ old('guardian_phone', $student->guardian_phone ?? '') }}">
            </div>
        </div>

    </div>
</div>

<div class="card-footer">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> Save Student
    </button>

    <a href="{{ route('students.index') }}" class="btn btn-secondary">
        Cancel
    </a>
</div>
