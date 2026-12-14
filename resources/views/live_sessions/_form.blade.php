<div class="form-group">
    <label>Select Course <span class="text-danger">*</span></label>

    <select name="course_id"
            id="course_id"
            class="form-control @error('course_id') is-invalid @enderror"
            required>

        <option value="">Select Course</option>

        @foreach($courses as $course)
            <option value="{{ $course->id }}"
                {{ old('course_id', $liveSession->course_id ?? request('course_id')) == $course->id ? 'selected' : '' }}>
                {{ $course->course_code }} - {{ $course->title }}
            </option>
        @endforeach

    </select>

    @error('course_id')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Select Lesson</label>

    <select name="lesson_id"
            id="lesson_id"
            class="form-control @error('lesson_id') is-invalid @enderror">

        <option value="">General Session (No Specific Lesson)</option>

        @foreach($courses as $course)
            @foreach($course->lessons as $lesson)
                <option value="{{ $lesson->id }}"
                        data-course="{{ $course->id }}"
                    {{ old('lesson_id', $liveSession->lesson_id ?? '') == $lesson->id ? 'selected' : '' }}>
                    {{ $course->course_code }} - {{ $lesson->title }}
                </option>
            @endforeach
        @endforeach

    </select>

    @error('lesson_id')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror

    <small class="form-text text-muted">
        Select a lesson or leave empty for a general live session.
    </small>
</div>

<div class="form-group">
    <label>Select Instructor <span class="text-danger">*</span></label>

    <select name="instructor_id"
            class="form-control @error('instructor_id') is-invalid @enderror"
            required>

        <option value="">Select Instructor</option>

        @foreach($instructors as $instructor)
            <option value="{{ $instructor->id }}"
                {{ old('instructor_id', $liveSession->instructor_id ?? auth()->id()) == $instructor->id ? 'selected' : '' }}>
                {{ $instructor->name }} ({{ $instructor->email }})
            </option>
        @endforeach

    </select>

    @error('instructor_id')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Session Title <span class="text-danger">*</span></label>

    <input type="text"
           name="title"
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $liveSession->title ?? '') }}"
           placeholder="Example: Introduction to Computer Systems"
           required>

    @error('title')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Session Description</label>

    <textarea name="description"
              rows="4"
              class="form-control @error('description') is-invalid @enderror"
              placeholder="Describe what will be covered during this live session">{{ old('description', $liveSession->description ?? '') }}</textarea>

    @error('description')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Scheduled Start Date & Time <span class="text-danger">*</span></label>

    <input type="datetime-local"
           name="scheduled_start_at"
           class="form-control @error('scheduled_start_at') is-invalid @enderror"
           value="{{ old('scheduled_start_at', isset($liveSession) ? $liveSession->scheduled_start_at->format('Y-m-d\TH:i') : '') }}"
           required>

    @error('scheduled_start_at')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label>Scheduled End Date & Time <span class="text-danger">*</span></label>

    <input type="datetime-local"
           name="scheduled_end_at"
           class="form-control @error('scheduled_end_at') is-invalid @enderror"
           value="{{ old('scheduled_end_at', isset($liveSession) ? $liveSession->scheduled_end_at->format('Y-m-d\TH:i') : '') }}"
           required>

    @error('scheduled_end_at')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <div class="custom-control custom-checkbox">
        <input type="checkbox"
               name="recording_enabled"
               id="recording_enabled"
               value="1"
               class="custom-control-input"
               {{ old('recording_enabled', $liveSession->recording_enabled ?? true) ? 'checked' : '' }}>

        <label class="custom-control-label" for="recording_enabled">
            Enable Automatic Recording
        </label>
    </div>

    <small class="form-text text-muted">
        The session will be prepared for recording when LiveKit integration is implemented.
    </small>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const courseSelect = document.getElementById('course_id');
        const lessonSelect = document.getElementById('lesson_id');

        function filterLessons() {
            const selectedCourse = courseSelect.value;
            const selectedLesson = lessonSelect.value;

            Array.from(lessonSelect.options).forEach(function (option) {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }

                option.hidden = option.dataset.course !== selectedCourse;
            });

            const currentOption = lessonSelect.options[lessonSelect.selectedIndex];

            if (currentOption && currentOption.hidden) {
                lessonSelect.value = '';
            }
        }

        courseSelect.addEventListener('change', filterLessons);

        filterLessons();
    });
</script>
