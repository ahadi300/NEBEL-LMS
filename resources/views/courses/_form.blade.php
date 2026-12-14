<div class="form-group">
    <label>Course Code <span class="text-danger">*</span></label>
    <input type="text" name="course_code"
           class="form-control @error('course_code') is-invalid @enderror"
           value="{{ old('course_code', $course->course_code ?? '') }}"
           placeholder="Example: ICT101" required>
    @error('course_code')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Course Title <span class="text-danger">*</span></label>
    <input type="text" name="title"
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $course->title ?? '') }}"
           placeholder="Enter course title" required>
    @error('title')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Category</label>
    <input type="text" name="category"
           class="form-control @error('category') is-invalid @enderror"
           value="{{ old('category', $course->category ?? '') }}"
           placeholder="Example: Information Technology">
    @error('category')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

@if(auth()->user()->isSuperAdmin())
    <div class="form-group">
        <label>Institution <span class="text-danger">*</span></label>
        <select name="institution_id" id="institution_id"
                class="form-control @error('institution_id') is-invalid @enderror" required>
            <option value="">Select Institution</option>
            @foreach($institutions as $institution)
                <option value="{{ $institution->id }}"
                    {{ old('institution_id', $course->institution_id ?? '') == $institution->id ? 'selected' : '' }}>
                    {{ $institution->institution_name }}
                </option>
            @endforeach
        </select>
        @error('institution_id')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>
@endif

@if(auth()->user()->isSuperAdmin() || auth()->user()->isInstitutionAdmin())
    <div class="form-group">
        <label>Instructor <span class="text-danger">*</span></label>
        <select name="instructor_id"
                class="form-control @error('instructor_id') is-invalid @enderror" required>
            <option value="">Select Instructor</option>
            @foreach($instructors as $instructor)
                <option value="{{ $instructor->id }}"
                    {{ old('instructor_id', $course->instructor_id ?? '') == $instructor->id ? 'selected' : '' }}>
                    {{ $instructor->name }} ({{ $instructor->email }})
                </option>
            @endforeach
        </select>
        @error('instructor_id')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>
@endif

<div class="form-group">
    <label>Course Description</label>
    <textarea name="description" rows="4"
              class="form-control @error('description') is-invalid @enderror"
              placeholder="Describe this course">{{ old('description', $course->description ?? '') }}</textarea>
    @error('description')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Course Thumbnail</label>
    <input type="file" name="thumbnail"
           class="form-control-file @error('thumbnail') is-invalid @enderror"
           accept="image/*">
    @error('thumbnail')
        <span class="text-danger">{{ $message }}</span>
    @enderror

    @if(isset($course) && $course->thumbnail)
        <div class="mt-2">
            <img src="{{ asset('storage/' . $course->thumbnail) }}"
                 alt="Course Thumbnail" width="150">
        </div>
    @endif
</div>

<hr>
<h5 class="mb-3">Course Schedule and Duration</h5>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Course Start Date</label>
            <input type="date" name="start_date"
                   class="form-control @error('start_date') is-invalid @enderror"
                   value="{{ old('start_date', isset($course) && $course->start_date ? $course->start_date->format('Y-m-d') : '') }}">
            @error('start_date')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>Course End Date</label>
            <input type="date" name="end_date"
                   class="form-control @error('end_date') is-invalid @enderror"
                   value="{{ old('end_date', isset($course) && $course->end_date ? $course->end_date->format('Y-m-d') : '') }}">
            @error('end_date')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group">
    <label>Course Duration (Months)</label>
    <input type="number" name="duration_months"
           class="form-control @error('duration_months') is-invalid @enderror"
           value="{{ old('duration_months', $course->duration_months ?? '') }}"
           min="1" placeholder="Example: 6">
    @error('duration_months')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Total Learning Hours</label>
    <input type="number" name="duration_hours"
           class="form-control @error('duration_hours') is-invalid @enderror"
           value="{{ old('duration_hours', $course->duration_hours ?? '') }}"
           min="1" placeholder="Example: 120">
    @error('duration_hours')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
    <small class="form-text text-muted">
        Total estimated learning hours for the entire course.
    </small>
</div>

<hr>
<h5 class="mb-3">Course Settings</h5>

<div class="form-group">
    <label>Course Level <span class="text-danger">*</span></label>
    <select name="level"
            class="form-control @error('level') is-invalid @enderror" required>
        @foreach(['beginner' => 'Beginner', 'intermediate' => 'Intermediate', 'advanced' => 'Advanced'] as $value => $label)
            <option value="{{ $value }}"
                {{ old('level', $course->level ?? 'beginner') === $value ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('level')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Course Status <span class="text-danger">*</span></label>
    <select name="status"
            class="form-control @error('status') is-invalid @enderror" required>
        @foreach(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'] as $value => $label)
            <option value="{{ $value }}"
                {{ old('status', $course->status ?? 'draft') === $value ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('status')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>
