@extends('layouts.app')

@section('title', 'Edit Live Session')
@section('page_title', 'Edit Live Session')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-10">

            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">Update Live Session Information</h3>
                </div>

                <form action="{{ route('live-sessions.update', $liveSession->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        @include('live_sessions._form')
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i>
                            Update Session
                        </button>

                        <a href="{{ route('live-sessions.index') }}"
                           class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection
