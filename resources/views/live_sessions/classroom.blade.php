@extends('layouts.app')

@section('title', 'Live Classroom | NEBEL LMS')
@section('page_title', 'Live Classroom')

@section('content')

@php
    $currentUser = auth()->user();

    $canUploadRecording =
        $currentUser->isInstructor()
        && $liveSession->instructor_id == $currentUser->id;

    $canJoinClassroom = in_array(
        $liveSession->status,
        ['scheduled', 'live'],
        true
    );
@endphp

<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row mb-3">
        <div class="col-md-8">
            <h4>{{ $liveSession->title }}</h4>
            <p class="text-muted">
                Course: {{ $liveSession->course->title }}
            </p>
        </div>

        <div class="col-md-4 text-md-right">
            <span class="badge badge-secondary" id="connectionStatus">
                Not Connected
            </span>

            <span class="badge badge-info">
                {{ ucfirst($liveSession->status) }}
            </span>
        </div>
    </div>

    <div class="row">

        <div class="col-lg-8">

            {{-- Live Video Classroom --}}

            <div class="card card-dark">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-video mr-2"></i>
                        Live Video Classroom
                    </h3>
                </div>

                <div class="card-body bg-dark">

                    <div id="videoContainer"
                         class="d-flex flex-wrap justify-content-center align-items-center"
                         style="min-height: 380px; width: 100%; background: #343a40; border-radius: 8px; overflow: hidden;">

                        <div id="classroomPlaceholder"
                             class="text-center text-white p-5">

                            <i class="fas fa-video fa-3x mb-3"></i>

                            <h5>Welcome to NEBEL LMS Live Classroom</h5>

                            <p>Click Join Classroom to start.</p>

                        </div>

                    </div>

                </div>

                <div class="card-footer text-center">

                    @if($canJoinClassroom)

                        <button id="joinButton" class="btn btn-success">
                            <i class="fas fa-sign-in-alt mr-1"></i>
                            Join Classroom
                        </button>

                    @else

                        <button id="joinButton"
                                class="btn btn-secondary"
                                disabled>
                            <i class="fas fa-lock mr-1"></i>
                            Session Not Available for Joining
                        </button>

                    @endif

                    <button id="cameraButton"
                            class="btn btn-primary"
                            disabled>
                        <i class="fas fa-video mr-1"></i>
                        Camera
                    </button>

                    <button id="microphoneButton"
                            class="btn btn-primary"
                            disabled>
                        <i class="fas fa-microphone mr-1"></i>
                        Microphone
                    </button>

                    <button id="screenShareButton"
                            class="btn btn-info"
                            disabled>
                        <i class="fas fa-desktop mr-1"></i>
                        Share Screen
                    </button>

                    <button id="leaveButton"
                            class="btn btn-danger"
                            disabled>
                        <i class="fas fa-phone-slash mr-1"></i>
                        Leave
                    </button>

                    <button id="raiseHandButton"
                            class="btn btn-warning mt-2"
                            disabled>
                        <i class="fas fa-hand-paper mr-1"></i>
                        Raise Hand
                    </button>

                </div>

                <div class="card-footer">
                    <div id="deviceMessage" class="text-muted text-center">
                        Camera and microphone will be optional.
                    </div>
                </div>

            </div>

        </div>

        <div class="col-lg-4">

            {{-- Participants --}}

            <div class="card card-primary">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users mr-2"></i>
                        Participants
                    </h3>
                </div>

                <div class="card-body">

                    <h4>
                        <span id="participantCount">0</span>
                        <small class="text-muted">Connected</small>
                    </h4>

                    <ul id="participantList"
                        class="list-group list-group-flush">
                    </ul>

                </div>

            </div>

            {{-- Live Chat --}}

            <div class="card card-success">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-comments mr-2"></i>
                        Live Chat
                    </h3>
                </div>

                <div class="card-body">

                    <div id="chatMessages"
                         class="border rounded p-2 mb-3"
                         style="height: 260px; overflow-y: auto; background: #f8f9fa;">

                        <div id="chatPlaceholder"
                             class="text-center text-muted mt-5">
                            <i class="fas fa-comments fa-2x mb-2"></i>
                            <p>Messages will appear here.</p>
                        </div>

                    </div>

                    <div class="mb-2">

                        <button type="button" class="btn btn-light btn-sm emoji-button" data-emoji="😀">😀</button>
                        <button type="button" class="btn btn-light btn-sm emoji-button" data-emoji="😂">😂</button>
                        <button type="button" class="btn btn-light btn-sm emoji-button" data-emoji="😍">😍</button>
                        <button type="button" class="btn btn-light btn-sm emoji-button" data-emoji="👍">👍</button>
                        <button type="button" class="btn btn-light btn-sm emoji-button" data-emoji="❤️">❤️</button>
                        <button type="button" class="btn btn-light btn-sm emoji-button" data-emoji="👏">👏</button>
                        <button type="button" class="btn btn-light btn-sm emoji-button" data-emoji="🙏">🙏</button>
                        <button type="button" class="btn btn-light btn-sm emoji-button" data-emoji="🎉">🎉</button>

                    </div>

                    <div class="input-group">

                        <input type="text"
                               id="chatInput"
                               class="form-control"
                               placeholder="Type your message..."
                               maxlength="1000"
                               disabled>

                        <div class="input-group-append">
                            <button id="sendMessageButton"
                                    class="btn btn-success"
                                    disabled>
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>

                    </div>

                    <small class="text-muted">
                        Messages are available during the live session.
                    </small>

                </div>

            </div>

            {{-- Session Information --}}

            <div class="card card-info">

                <div class="card-header">
                    <h3 class="card-title">Session Information</h3>
                </div>

                <div class="card-body">

                    <p>
                        <strong>Instructor:</strong><br>
                        {{ $liveSession->instructor->name ?? 'Not assigned' }}
                    </p>

                    <p>
                        <strong>Start Time:</strong><br>
                        {{ $liveSession->scheduled_start_at
                            ? $liveSession->scheduled_start_at->format('d M Y, H:i')
                            : 'Not scheduled' }}
                    </p>

                    <p>
                        <strong>End Time:</strong><br>
                        {{ $liveSession->scheduled_end_at
                            ? $liveSession->scheduled_end_at->format('d M Y, H:i')
                            : 'Not scheduled' }}
                    </p>

                    <p>
                        <strong>Recording:</strong><br>
                        {{ $liveSession->recording_enabled ? 'Enabled' : 'Disabled' }}
                    </p>

                </div>

            </div>

            {{-- Session Recordings --}}

            <div class="card card-danger">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-film mr-2"></i>
                        Session Recordings
                    </h3>
                </div>

                <div class="card-body">

                    @if($canUploadRecording)

                        <form action="{{ route('live-sessions.recordings.store', $liveSession->id) }}"
                              method="POST"
                              enctype="multipart/form-data"
                              class="mb-4">

                            @csrf

                            <div class="form-group">
                                <label for="recordingTitle">Recording Title</label>

                                <input type="text"
                                       name="title"
                                       id="recordingTitle"
                                       class="form-control"
                                       maxlength="255"
                                       value="{{ old('title') }}"
                                       placeholder="Enter recording title">
                            </div>

                            <div class="form-group">
                                <label for="recordingFile">Select MP4 Video</label>

                                <input type="file"
                                       name="recording"
                                       id="recordingFile"
                                       class="form-control-file"
                                       accept=".mp4,video/mp4"
                                       required>

                                <small class="form-text text-muted">
                                    MP4 video only. Maximum file size: 250 MB.
                                </small>
                            </div>

                            <button type="submit"
                                    class="btn btn-danger btn-block"
                                    id="uploadRecordingButton">

                                <i class="fas fa-upload mr-1"></i>
                                Upload Recording

                            </button>

                        </form>

                        <hr>

                    @endif

                    <h6 class="font-weight-bold mb-3">
                        Available Recordings
                    </h6>

                    @forelse($liveSession->recordings as $recording)

                        @php
                            $canDeleteRecording =
                                $currentUser->isSuperAdmin()
                                || (
                                    $currentUser->isInstructor()
                                    && $liveSession->instructor_id == $currentUser->id
                                    && $recording->uploaded_by == $currentUser->id
                                    && empty($recording->egress_id)
                                );
                        @endphp

                        <div class="border rounded p-3 mb-3">

                            <strong class="d-block mb-2">
                                {{ $recording->title }}
                            </strong>

                            <p class="text-muted small mb-2">

                                <i class="fas fa-file-video mr-1"></i>
                                {{ $recording->file_name ?? 'Recording file' }}

                                <br>

                                <i class="fas fa-database mr-1"></i>

                                @if($recording->file_size)
                                    {{ number_format($recording->file_size / 1048576, 2) }} MB
                                @else
                                    Size unavailable
                                @endif

                                <br>

                                <i class="fas fa-user mr-1"></i>
                                Uploaded by:
                                {{ $recording->uploader->name ?? 'System' }}

                                <br>

                                <i class="fas fa-calendar mr-1"></i>
                                {{ $recording->created_at->format('d M Y, H:i') }}

                                <br>

                                <span class="badge badge-success mt-1">
                                    {{ ucfirst($recording->status) }}
                                </span>

                            </p>

                            @if($recording->status === 'ready' && $recording->file_path)

                                <a href="{{ route('live-sessions.recordings.watch', [
                                        $liveSession->id,
                                        $recording->id
                                    ]) }}"
                                   class="btn btn-success btn-sm btn-block mb-2"
                                   target="_blank"
                                   rel="noopener">

                                    <i class="fas fa-play-circle mr-1"></i>
                                    Watch Recording

                                </a>

                                <video controls
                                       preload="metadata"
                                       class="w-100 mb-2"
                                       style="max-height: 220px; background: #000; border-radius: 5px;">

                                    <source src="{{ route('live-sessions.recordings.watch', [
                                        $liveSession->id,
                                        $recording->id
                                    ]) }}" type="video/mp4">

                                    Your browser does not support video playback.

                                </video>

                                <a href="{{ route('live-sessions.recordings.download', [
                                        $liveSession->id,
                                        $recording->id
                                    ]) }}"
                                   class="btn btn-primary btn-sm btn-block mb-2">

                                    <i class="fas fa-download mr-1"></i>
                                    Download Recording

                                </a>

                                @if($canDeleteRecording)

                                    <form action="{{ route('live-sessions.recordings.destroy', [
                                            $liveSession->id,
                                            $recording->id
                                        ]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this recording permanently?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm btn-block">

                                            <i class="fas fa-trash mr-1"></i>
                                            Delete Recording

                                        </button>

                                    </form>

                                @endif

                            @else

                                <div class="alert alert-warning small mb-0">
                                    This recording is not ready for playback yet.
                                </div>

                            @endif

                        </div>

                    @empty

                        <div class="text-center text-muted p-3">

                            <i class="fas fa-film fa-2x mb-2"></i>

                            <p class="mb-0">
                                No recordings available yet.
                            </p>

                        </div>

                    @endforelse

                    <small class="text-muted">
                        Recordings remain available until deleted by an authorized administrator.
                    </small>

                </div>

            </div>

            {{-- Classroom Materials --}}

            <div class="card card-warning">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-paperclip mr-2"></i>
                        Classroom Materials
                    </h3>
                </div>

                <div class="card-body">

                    @if($currentUser->isInstructor())

                        <form action="{{ route('live-sessions.attachments.store', $liveSession->id) }}"
                              method="POST"
                              enctype="multipart/form-data"
                              class="mb-4">

                            @csrf

                            <div class="form-group">
                                <label for="materialTitle">Material Title</label>

                                <input type="text"
                                       name="title"
                                       id="materialTitle"
                                       class="form-control"
                                       maxlength="255"
                                       value="{{ old('title') }}"
                                       required>
                            </div>

                            <div class="form-group">
                                <label for="materialAttachment">Select File</label>

                                <input type="file"
                                       name="attachment"
                                       id="materialAttachment"
                                       class="form-control-file"
                                       accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png"
                                       required>

                                <small class="form-text text-muted">
                                    Allowed: PDF, Word, PowerPoint, Excel, TXT and images.
                                    Maximum size: 20 MB.
                                </small>
                            </div>

                            <button type="submit" class="btn btn-success btn-block">
                                <i class="fas fa-upload mr-1"></i>
                                Upload Material
                            </button>

                        </form>

                        <hr>

                    @endif

                    <h6 class="font-weight-bold mb-3">Available Materials</h6>

                    @forelse($liveSession->attachments as $attachment)

                        @php
                            $extension = strtolower(
                                pathinfo($attachment->file_name, PATHINFO_EXTENSION)
                            );

                            $canPreview = in_array(
                                $extension,
                                ['pdf', 'jpg', 'jpeg', 'png', 'docx', 'xls', 'xlsx'],
                                true
                            );
                        @endphp

                        <div class="border rounded p-3 mb-3">

                            <strong class="d-block mb-1">
                                {{ $attachment->title }}
                            </strong>

                            <p class="text-muted small mb-2">
                                <i class="fas fa-file mr-1"></i>
                                {{ $attachment->file_name }}

                                <br>

                                <i class="fas fa-database mr-1"></i>
                                {{ number_format($attachment->file_size / 1024, 1) }} KB

                                <br>

                                <i class="fas fa-user mr-1"></i>
                                Uploaded by:
                                {{ $attachment->uploader->name ?? 'Unknown' }}
                            </p>

                            @if($canPreview)

                                <button type="button"
                                        class="btn btn-info btn-sm btn-block mb-2 preview-attachment-button"
                                        data-preview-url="{{ route('live-sessions.attachments.preview', [
                                            $liveSession->id,
                                            $attachment->id
                                        ]) }}"
                                        data-preview-title="{{ $attachment->title }}"
                                        data-preview-extension="{{ $extension }}">

                                    <i class="fas fa-eye mr-1"></i>
                                    View Material

                                </button>

                            @else

                                <div class="alert alert-light border small py-2">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Preview for this file type is not available yet.
                                </div>

                            @endif

                            <a href="{{ route('live-sessions.attachments.download', [
                                    $liveSession->id,
                                    $attachment->id
                                ]) }}"
                               class="btn btn-primary btn-sm btn-block mb-2">

                                <i class="fas fa-download mr-1"></i>
                                Download Original

                            </a>

                            @if($currentUser->isInstructor())

                                <form action="{{ route('live-sessions.attachments.destroy', [
                                        $liveSession->id,
                                        $attachment->id
                                    ]) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this material?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm btn-block">

                                        <i class="fas fa-trash mr-1"></i>
                                        Delete Material

                                    </button>

                                </form>

                            @endif

                        </div>

                    @empty

                        <div class="text-center text-muted p-3">

                            <i class="fas fa-folder-open fa-2x mb-2"></i>

                            <p class="mb-0">
                                No materials uploaded yet.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</div>

{{-- Attachment Preview Modal --}}

<div class="modal fade"
     id="attachmentPreviewModal"
     tabindex="-1"
     role="dialog"
     aria-labelledby="attachmentPreviewTitle"
     aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">

        <div class="modal-content">

            <div class="modal-header bg-info">
                <h5 class="modal-title" id="attachmentPreviewTitle">
                    <i class="fas fa-eye mr-2"></i>
                    Attachment Preview
                </h5>

                <button type="button"
                        class="close text-white"
                        data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body" style="min-height: 65vh;">

                <div id="attachmentPreviewLoading"
                     class="text-center py-5 d-none">
                    <i class="fas fa-spinner fa-spin fa-3x text-info mb-3"></i>
                    <p>Loading document preview...</p>
                </div>

                <div id="attachmentPreviewError"
                     class="alert alert-danger d-none"></div>

                <div id="attachmentPreviewContent"
                     style="width: 100%; min-height: 60vh; overflow: auto;">
                </div>

            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i>
                    Close Preview
                </button>
            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/mammoth@1.9.0/mammoth.browser.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/dompurify@3.2.6/dist/purify.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/livekit-client/dist/livekit-client.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const sessionId = @json($liveSession->id);

    const csrfMeta = document.querySelector('meta[name="csrf-token"]');

    const csrfToken = csrfMeta
        ? csrfMeta.getAttribute('content')
        : '';

    const joinButton = document.getElementById('joinButton');
    const leaveButton = document.getElementById('leaveButton');
    const cameraButton = document.getElementById('cameraButton');
    const microphoneButton = document.getElementById('microphoneButton');
    const screenShareButton = document.getElementById('screenShareButton');
    const raiseHandButton = document.getElementById('raiseHandButton');

    const connectionStatus = document.getElementById('connectionStatus');
    const videoContainer = document.getElementById('videoContainer');
    const participantCount = document.getElementById('participantCount');
    const participantList = document.getElementById('participantList');
    const deviceMessage = document.getElementById('deviceMessage');

    const chatMessages = document.getElementById('chatMessages');
    const chatInput = document.getElementById('chatInput');
    const sendMessageButton = document.getElementById('sendMessageButton');

    let room = null;
    let canPublish = false;
    let cameraEnabled = false;
    let microphoneEnabled = false;
    let screenShareEnabled = false;
    let isLeaving = false;
    let handRaised = false;

    const raisedHands = new Set();

    const DATA_TOPIC = 'nebel-classroom';

    function updateStatus(message, type = 'secondary') {
        connectionStatus.textContent = message;
        connectionStatus.className = 'badge badge-' + type;
    }

    function showPlaceholder(message = 'Click Join Classroom to start.') {

        let placeholder = document.getElementById('classroomPlaceholder');

        if (!placeholder) {
            placeholder = document.createElement('div');
            placeholder.id = 'classroomPlaceholder';
            placeholder.className = 'text-center text-white p-5';
            videoContainer.appendChild(placeholder);
        }

        placeholder.innerHTML = `
            <i class="fas fa-video fa-3x mb-3"></i>
            <h5>Welcome to NEBEL LMS Live Classroom</h5>
            <p>${message}</p>
        `;
    }

    function removePlaceholder() {
        const placeholder = document.getElementById('classroomPlaceholder');

        if (placeholder) {
            placeholder.remove();
        }
    }

    function updateParticipants() {

        if (!room) return;

        const participants = [
            room.localParticipant,
            ...Array.from(room.remoteParticipants.values())
        ];

        participantCount.textContent = participants.length;
        participantList.innerHTML = '';

        participants.forEach(function (participant) {

            const item = document.createElement('li');

            item.className =
                'list-group-item d-flex justify-content-between align-items-center';

            const name = document.createElement('span');
            name.textContent = participant.identity;

            item.appendChild(name);

            if (raisedHands.has(participant.identity)) {

                const handBadge = document.createElement('span');

                handBadge.className = 'badge badge-warning';
                handBadge.textContent = '✋ Hand Raised';

                item.appendChild(handBadge);
            }

            participantList.appendChild(item);
        });
    }

    function createVideoElement(identity) {

        const elementId = 'participant-' + identity;

        let tile = document.getElementById(elementId);

        if (!tile) {

            removePlaceholder();

            tile = document.createElement('div');

            tile.id = elementId;
            tile.className = 'm-2 text-center';
            tile.style.width = '100%';
            tile.style.maxWidth = '420px';

            const title = document.createElement('p');

            title.className = 'text-white';
            title.textContent = identity;

            tile.appendChild(title);

            videoContainer.appendChild(tile);
        }

        return tile;
    }

    function attachTrack(track, participant) {

        const tile = createVideoElement(participant.identity);

        const element = track.attach();

        if (track.kind === 'video') {

            element.style.width = '100%';
            element.style.maxWidth = '400px';
            element.style.borderRadius = '8px';
            element.style.background = '#000';

            element.autoplay = true;
            element.playsInline = true;
        }

        if (track.kind === 'audio') {
            element.autoplay = true;
        }

        tile.appendChild(element);
    }

    function removeParticipant(participant) {

        const tile = document.getElementById(
            'participant-' + participant.identity
        );

        if (tile) {
            tile.remove();
        }

        raisedHands.delete(participant.identity);

        if (videoContainer.children.length === 0) {
            showPlaceholder('Waiting for participants...');
        }
    }

    function addChatMessage(sender, message, isOwnMessage = false) {

        const placeholder = document.getElementById('chatPlaceholder');

        if (placeholder) {
            placeholder.remove();
        }

        const messageWrapper = document.createElement('div');
        messageWrapper.className = 'mb-3';

        const senderName = document.createElement('strong');

        senderName.className = isOwnMessage
            ? 'text-success'
            : 'text-primary';

        senderName.textContent = isOwnMessage
            ? sender + ' (You)'
            : sender;

        const messageText = document.createElement('div');

        messageText.className = 'p-2 rounded mt-1';
        messageText.style.background = '#ffffff';
        messageText.style.overflowWrap = 'anywhere';
        messageText.textContent = message;

        const timestamp = document.createElement('small');

        timestamp.className = 'text-muted';

        timestamp.textContent = new Date().toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit'
        });

        messageWrapper.appendChild(senderName);
        messageWrapper.appendChild(messageText);
        messageWrapper.appendChild(timestamp);

        chatMessages.appendChild(messageWrapper);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    async function publishClassroomData(data) {

        if (!room) {
            throw new Error('You are not connected to the classroom.');
        }

        const payload = new TextEncoder().encode(JSON.stringify(data));

        await room.localParticipant.publishData(payload, {
            reliable: true,
            topic: DATA_TOPIC
        });
    }

    async function sendChatMessage() {

        if (!room) return;

        const message = chatInput.value.trim();

        if (!message) return;

        if (message.length > 1000) {
            alert('Message cannot exceed 1000 characters.');
            return;
        }

        sendMessageButton.disabled = true;

        try {

            await publishClassroomData({
                type: 'chat',
                message: message
            });

            addChatMessage(
                room.localParticipant.identity,
                message,
                true
            );

            chatInput.value = '';

        } catch (error) {

            console.error('Chat message error:', error);
            alert('Unable to send message. Please try again.');

        } finally {

            sendMessageButton.disabled = !room;
        }
    }

    async function toggleRaiseHand() {

        if (!room) return;

        try {

            const newState = !handRaised;

            await publishClassroomData({
                type: 'raise_hand',
                raised: newState
            });

            handRaised = newState;

            if (handRaised) {

                raisedHands.add(room.localParticipant.identity);

                raiseHandButton.innerHTML =
                    '<i class="fas fa-hand-paper mr-1"></i> Lower Hand';

                raiseHandButton.classList.remove('btn-warning');
                raiseHandButton.classList.add('btn-secondary');

            } else {

                raisedHands.delete(room.localParticipant.identity);

                raiseHandButton.innerHTML =
                    '<i class="fas fa-hand-paper mr-1"></i> Raise Hand';

                raiseHandButton.classList.remove('btn-secondary');
                raiseHandButton.classList.add('btn-warning');
            }

            updateParticipants();

        } catch (error) {

            console.error('Raise hand error:', error);
            alert('Unable to update your hand status.');
        }
    }

    function handleDataReceived(payload, participant, kind, topic) {

        if (topic && topic !== DATA_TOPIC) return;
        if (!participant || !room) return;

        if (participant.identity === room.localParticipant.identity) {
            return;
        }

        try {

            const decoded = new TextDecoder().decode(payload);
            const data = JSON.parse(decoded);

            if (data.type === 'chat') {

                if (
                    typeof data.message !== 'string' ||
                    data.message.trim() === ''
                ) {
                    return;
                }

                addChatMessage(participant.identity, data.message);
            }

            if (data.type === 'raise_hand') {

                if (data.raised === true) {
                    raisedHands.add(participant.identity);
                } else {
                    raisedHands.delete(participant.identity);
                }

                updateParticipants();
            }

        } catch (error) {

            console.error('Unable to process classroom message:', error);
        }
    }

    function resetControls() {

        joinButton.disabled = !@json($canJoinClassroom);

        leaveButton.disabled = true;

        cameraButton.disabled = true;
        microphoneButton.disabled = true;
        screenShareButton.disabled = true;
        raiseHandButton.disabled = true;

        sendMessageButton.disabled = true;
        chatInput.disabled = true;

        cameraEnabled = false;
        microphoneEnabled = false;
        screenShareEnabled = false;
        handRaised = false;

        raisedHands.clear();

        cameraButton.innerHTML =
            '<i class="fas fa-video mr-1"></i> Camera';

        microphoneButton.innerHTML =
            '<i class="fas fa-microphone mr-1"></i> Microphone';

        screenShareButton.innerHTML =
            '<i class="fas fa-desktop mr-1"></i> Share Screen';

        raiseHandButton.innerHTML =
            '<i class="fas fa-hand-paper mr-1"></i> Raise Hand';

        raiseHandButton.classList.remove('btn-secondary');
        raiseHandButton.classList.add('btn-warning');

        participantCount.textContent = '0';
        participantList.innerHTML = '';

        videoContainer.innerHTML = '';

        showPlaceholder();

        chatMessages.innerHTML = `
            <div id="chatPlaceholder"
                 class="text-center text-muted mt-5">
                <i class="fas fa-comments fa-2x mb-2"></i>
                <p>Messages will appear here.</p>
            </div>
        `;

        room = null;
        canPublish = false;
    }

    async function joinClassroom() {

        if (room || joinButton.disabled) return;

        try {

            joinButton.disabled = true;

            updateStatus('Connecting...', 'warning');

            deviceMessage.textContent = 'Connecting to LiveKit...';

            showPlaceholder('Connecting to classroom...');

            if (typeof LivekitClient === 'undefined') {

                throw new Error(
                    'LiveKit library could not be loaded. Check your internet connection.'
                );
            }

            const response = await fetch(
                '/live-sessions/' + sessionId + '/token',
                {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    credentials: 'same-origin'
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(
                    data.message || 'Unable to obtain access token.'
                );
            }

            canPublish = data.can_publish;

            const newRoom = new LivekitClient.Room({
                adaptiveStream: true,
                dynacast: true
            });

            room = newRoom;

            newRoom.on(
                LivekitClient.RoomEvent.TrackSubscribed,
                function (track, publication, participant) {
                    attachTrack(track, participant);
                }
            );

            newRoom.on(
                LivekitClient.RoomEvent.TrackUnsubscribed,
                function (track, publication, participant) {

                    track.detach().forEach(function (element) {
                        element.remove();
                    });

                    const tile = document.getElementById(
                        'participant-' + participant.identity
                    );

                    if (tile && tile.children.length <= 1) {
                        tile.remove();
                    }

                    if (videoContainer.children.length === 0) {
                        showPlaceholder('Waiting for participants...');
                    }
                }
            );

            newRoom.on(
                LivekitClient.RoomEvent.ParticipantConnected,
                updateParticipants
            );

            newRoom.on(
                LivekitClient.RoomEvent.ParticipantDisconnected,
                function (participant) {
                    removeParticipant(participant);
                    updateParticipants();
                }
            );

            newRoom.on(
                LivekitClient.RoomEvent.DataReceived,
                handleDataReceived
            );

            newRoom.on(
                LivekitClient.RoomEvent.Disconnected,
                function () {

                    if (isLeaving) return;

                    updateStatus('Disconnected', 'secondary');

                    resetControls();

                    deviceMessage.textContent =
                        'You have been disconnected from the classroom.';
                }
            );

            await newRoom.connect(data.server_url, data.token);

            updateStatus('Connected', 'success');

            leaveButton.disabled = false;
            raiseHandButton.disabled = false;

            chatInput.disabled = false;
            sendMessageButton.disabled = false;

            if (canPublish) {

                cameraButton.disabled = false;
                microphoneButton.disabled = false;
                screenShareButton.disabled = false;

                deviceMessage.textContent =
                    'You have joined. Camera and microphone are optional.';

            } else {

                deviceMessage.textContent =
                    'You joined as an observer. Chat and Raise Hand are available.';
            }

            joinButton.disabled = true;

            const existingVideoTiles = videoContainer.querySelector(
                '[id^="participant-"]'
            );

            if (!existingVideoTiles) {
                showPlaceholder('You are connected. Waiting for video...');
            }

            updateParticipants();

        } catch (error) {

            console.error('Live classroom error:', error);

            if (room) {

                const failedRoom = room;
                room = null;

                try {
                    await failedRoom.disconnect();
                } catch (disconnectError) {
                    console.error('Disconnect error:', disconnectError);
                }
            }

            resetControls();

            updateStatus('Connection Failed', 'danger');

            deviceMessage.textContent =
                error.message || 'Unable to join the classroom.';

            alert(error.message || 'Unable to join the classroom.');
        }
    }

    async function toggleCamera() {

        if (!room || !canPublish) return;

        try {

            if (!cameraEnabled) {
                await room.localParticipant.setCameraEnabled(true);
                cameraEnabled = true;
            } else {
                await room.localParticipant.setCameraEnabled(false);
                cameraEnabled = false;
            }

            cameraButton.innerHTML = cameraEnabled
                ? '<i class="fas fa-video mr-1"></i> Camera On'
                : '<i class="fas fa-video-slash mr-1"></i> Camera Off';

        } catch (error) {

            cameraEnabled = false;

            alert(
                'Camera is unavailable. You can continue attending without it.'
            );
        }
    }

    async function toggleMicrophone() {

        if (!room || !canPublish) return;

        try {

            if (!microphoneEnabled) {
                await room.localParticipant.setMicrophoneEnabled(true);
                microphoneEnabled = true;
            } else {
                await room.localParticipant.setMicrophoneEnabled(false);
                microphoneEnabled = false;
            }

            microphoneButton.innerHTML = microphoneEnabled
                ? '<i class="fas fa-microphone mr-1"></i> Microphone On'
                : '<i class="fas fa-microphone-slash mr-1"></i> Microphone Off';

        } catch (error) {

            microphoneEnabled = false;

            alert(
                'Microphone is unavailable. You can continue without it.'
            );
        }
    }

    async function toggleScreenShare() {

        if (!room || !canPublish) return;

        try {

            const newState = !screenShareEnabled;

            await room.localParticipant.setScreenShareEnabled(newState);

            screenShareEnabled = newState;

            screenShareButton.innerHTML = screenShareEnabled
                ? '<i class="fas fa-stop mr-1"></i> Stop Sharing'
                : '<i class="fas fa-desktop mr-1"></i> Share Screen';

        } catch (error) {

            screenShareEnabled = false;

            alert('Unable to share your screen.');
        }
    }

    async function leaveClassroom() {

        if (!room || isLeaving) return;

        isLeaving = true;
        leaveButton.disabled = true;

        try {

            const currentRoom = room;

            await currentRoom.disconnect();

        } catch (error) {

            console.error('Leave classroom error:', error);

        } finally {

            isLeaving = false;

            resetControls();

            updateStatus('Disconnected', 'secondary');

            deviceMessage.textContent =
                'You have left the classroom.';
        }
    }

    // Attachment Preview

    const previewButtons = document.querySelectorAll(
        '.preview-attachment-button'
    );

    const previewContent = document.getElementById(
        'attachmentPreviewContent'
    );

    const previewTitle = document.getElementById(
        'attachmentPreviewTitle'
    );

    const previewLoading = document.getElementById(
        'attachmentPreviewLoading'
    );

    const previewError = document.getElementById(
        'attachmentPreviewError'
    );

    let activePreviewUrl = null;

    function clearPreview() {

        previewContent.innerHTML = '';

        if (activePreviewUrl) {
            URL.revokeObjectURL(activePreviewUrl);
            activePreviewUrl = null;
        }
    }

    function showPreviewError(message) {

        previewError.textContent = message;
        previewError.classList.remove('d-none');
    }

    function showPreviewLoading() {
        previewLoading.classList.remove('d-none');
        previewError.classList.add('d-none');
    }

    function hidePreviewLoading() {
        previewLoading.classList.add('d-none');
    }

    function renderImageOrPdf(blob, extension) {

        activePreviewUrl = URL.createObjectURL(blob);

        if (extension === 'pdf') {

            const frame = document.createElement('iframe');

            frame.src = activePreviewUrl;
            frame.title = 'PDF Preview';
            frame.style.width = '100%';
            frame.style.height = '70vh';
            frame.style.border = '0';

            previewContent.appendChild(frame);

            return;
        }

        const image = document.createElement('img');

        image.src = activePreviewUrl;
        image.alt = 'Attachment Preview';
        image.style.maxWidth = '100%';
        image.style.maxHeight = '70vh';
        image.style.display = 'block';
        image.style.margin = 'auto';

        previewContent.appendChild(image);
    }

    function renderWordDocument(arrayBuffer) {

        if (
            typeof mammoth === 'undefined' ||
            typeof DOMPurify === 'undefined'
        ) {
            throw new Error(
                'Word document preview libraries could not be loaded.'
            );
        }

        return mammoth.convertToHtml({
            arrayBuffer: arrayBuffer
        }).then(function (result) {

            const safeHtml = DOMPurify.sanitize(result.value);

            const documentContainer = document.createElement('div');

            documentContainer.className = 'word-preview p-3';
            documentContainer.style.background = '#ffffff';
            documentContainer.style.color = '#212529';
            documentContainer.style.minHeight = '60vh';
            documentContainer.innerHTML = safeHtml;

            previewContent.appendChild(documentContainer);

            if (result.messages.length > 0) {
                console.warn('DOCX conversion messages:', result.messages);
            }
        });
    }

    function renderExcelDocument(arrayBuffer) {

        if (typeof XLSX === 'undefined') {
            throw new Error('Excel preview library could not be loaded.');
        }

        const workbook = XLSX.read(arrayBuffer, {
            type: 'array'
        });

        if (!workbook.SheetNames.length) {
            throw new Error(
                'This Excel file does not contain any worksheets.'
            );
        }

        const sheetNavigation = document.createElement('div');
        sheetNavigation.className = 'mb-3';

        const tableContainer = document.createElement('div');
        tableContainer.className = 'table-responsive border';

        previewContent.appendChild(sheetNavigation);
        previewContent.appendChild(tableContainer);

        function displaySheet(sheetName) {

            sheetNavigation.innerHTML = '';
            tableContainer.innerHTML = '';

            workbook.SheetNames.forEach(function (name) {

                const button = document.createElement('button');

                button.type = 'button';

                button.className = name === sheetName
                    ? 'btn btn-primary btn-sm mr-2 mb-2'
                    : 'btn btn-outline-primary btn-sm mr-2 mb-2';

                button.textContent = name;

                button.addEventListener('click', function () {
                    displaySheet(name);
                });

                sheetNavigation.appendChild(button);
            });

            const worksheet = workbook.Sheets[sheetName];

            const rows = XLSX.utils.sheet_to_json(worksheet, {
                header: 1,
                defval: '',
                raw: false
            });

            if (!rows.length) {
                tableContainer.textContent = 'This worksheet is empty.';
                return;
            }

            const table = document.createElement('table');

            table.className =
                'table table-bordered table-striped table-sm mb-0';

            const tbody = document.createElement('tbody');

            rows.slice(0, 500).forEach(function (row) {

                const tr = document.createElement('tr');

                row.slice(0, 30).forEach(function (cell) {

                    const td = document.createElement('td');

                    td.textContent = String(cell ?? '');

                    tr.appendChild(td);
                });

                tbody.appendChild(tr);
            });

            table.appendChild(tbody);
            tableContainer.appendChild(table);

            if (rows.length > 500) {

                const notice = document.createElement('p');

                notice.className = 'text-muted small mt-2';

                notice.textContent =
                    'Preview limited to the first 500 rows. Download the original file to view the complete worksheet.';

                tableContainer.appendChild(notice);
            }
        }

        displaySheet(workbook.SheetNames[0]);
    }

    previewButtons.forEach(function (button) {

        button.addEventListener('click', async function () {

            const previewUrl = button.dataset.previewUrl;
            const title = button.dataset.previewTitle;
            const extension = (
                button.dataset.previewExtension || ''
            ).toLowerCase();

            previewTitle.textContent = title || 'Attachment Preview';

            clearPreview();

            previewError.classList.add('d-none');

            showPreviewLoading();

            $('#attachmentPreviewModal').modal('show');

            try {

                const response = await fetch(previewUrl, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/octet-stream'
                    }
                });

                if (!response.ok) {
                    throw new Error(
                        'Unable to load attachment. HTTP status: ' +
                        response.status
                    );
                }

                const blob = await response.blob();

                if (!blob.size) {
                    throw new Error('The selected file is empty.');
                }

                if (['pdf', 'jpg', 'jpeg', 'png'].includes(extension)) {

                    renderImageOrPdf(blob, extension);

                } else if (extension === 'docx') {

                    await renderWordDocument(await blob.arrayBuffer());

                } else if (['xls', 'xlsx'].includes(extension)) {

                    renderExcelDocument(await blob.arrayBuffer());

                } else {

                    throw new Error(
                        'Preview is not supported for this file type.'
                    );
                }

            } catch (error) {

                console.error('Attachment preview error:', error);

                showPreviewError(
                    error.message || 'Unable to preview this attachment.'
                );

            } finally {

                hidePreviewLoading();
            }
        });
    });

    $('#attachmentPreviewModal').on('hidden.bs.modal', function () {

        clearPreview();

        previewError.classList.add('d-none');

        hidePreviewLoading();
    });

    joinButton.addEventListener('click', joinClassroom);

    leaveButton.addEventListener('click', leaveClassroom);

    cameraButton.addEventListener('click', toggleCamera);

    microphoneButton.addEventListener('click', toggleMicrophone);

    screenShareButton.addEventListener('click', toggleScreenShare);

    raiseHandButton.addEventListener('click', toggleRaiseHand);

    sendMessageButton.addEventListener('click', sendChatMessage);

    chatInput.addEventListener('keydown', function (event) {

        if (event.key === 'Enter') {

            event.preventDefault();

            sendChatMessage();
        }
    });

    document.querySelectorAll('.emoji-button').forEach(function (button) {

        button.addEventListener('click', function () {

            if (chatInput.disabled) return;

            const emoji = button.dataset.emoji;

            const start = chatInput.selectionStart;
            const end = chatInput.selectionEnd;

            const currentValue = chatInput.value;

            chatInput.value =
                currentValue.substring(0, start) +
                emoji +
                currentValue.substring(end);

            chatInput.focus();

            const newPosition = start + emoji.length;

            chatInput.setSelectionRange(
                newPosition,
                newPosition
            );
        });
    });

});
</script>

@endpush
