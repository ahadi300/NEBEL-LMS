@extends('layouts.app')

@section('title', 'Schedule Live Session')
@section('page_title', 'Schedule New Live Session')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-10">

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Live Session Information</h3>
                </div>

                <form action="{{ route('live-sessions.store') }}" method="POST">
                    @csrf

                    <div class="card-body">
                        @include('live_sessions._form')
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-calendar-check"></i>
                            Schedule Session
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
