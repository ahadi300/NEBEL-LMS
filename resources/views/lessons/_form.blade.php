<div class="form-group">
    <label>Select Course <span class="text-danger">*</span></label>

    <select name="course_id"
            class="form-control @error('course_id') is-invalid @enderror"
            required>
        <option value="">Select Course</option>

        @foreach($courses as $course)
            <option value="{{ $course->id }}"
                {{ old('course_id', $lesson->course_id ?? request('course_id')) == $course->id ? 'selected' : '' }}>
                {{ $course->course_code }} - {{ $course->title }}
            </option>
        @endforeach
    </select>

    @error('course_id')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Lesson Title <span class="text-danger">*</span></label>

    <input type="text" name="title"
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $lesson->title ?? '') }}"
           placeholder="Enter lesson title" required>

    @error('title')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Lesson Description</label>

    <textarea name="description" rows="4"
              class="form-control @error('description') is-invalid @enderror"
              placeholder="Describe what students will learn">{{ old('description', $lesson->description ?? '') }}</textarea>

    @error('description')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Lesson Type <span class="text-danger">*</span></label>

    <select name="lesson_type"
            class="form-control @error('lesson_type') is-invalid @enderror"
            required>
        @foreach([
            'video' => 'Video Lesson',
            'live_class' => 'Live Class',
            'text' => 'Text Lesson',
            'pdf' => 'PDF Lesson'
        ] as $value => $label)
            <option value="{{ $value }}"
                {{ old('lesson_type', $lesson->lesson_type ?? 'text') === $value ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>

    @error('lesson_type')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Video URL</label>

    <input type="url" name="video_url"
           class="form-control @error('video_url') is-invalid @enderror"
           value="{{ old('video_url', $lesson->video_url ?? '') }}"
           placeholder="https://example.com/video">

    @error('video_url')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Estimated Duration (Minutes)</label>

    <input type="number" name="duration_minutes"
           class="form-control @error('duration_minutes') is-invalid @enderror"
           value="{{ old('duration_minutes', $lesson->duration_minutes ?? '') }}"
           min="1" placeholder="Example: 45">

    @error('duration_minutes')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Lesson Order <span class="text-danger">*</span></label>

    <input type="number" name="lesson_order"
           class="form-control @error('lesson_order') is-invalid @enderror"
           value="{{ old('lesson_order', $lesson->lesson_order ?? 1) }}"
           min="1" required>

    <small class="form-text text-muted">
        Set the order in which students should study lessons.
    </small>

    @error('lesson_order')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Lesson Status <span class="text-danger">*</span></label>

    <select name="status"
            class="form-control @error('status') is-invalid @enderror"
            required>
        <option value="draft"
            {{ old('status', $lesson->status ?? 'draft') === 'draft' ? 'selected' : '' }}>
            Draft
        </option>

        <option value="published"
            {{ old('status', $lesson->status ?? 'draft') === 'published' ? 'selected' : '' }}>
            Published
        </option>
    </select>

    @error('status')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>
