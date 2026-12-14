
@extends('layouts.app')

@section('title', 'Edit Instructor')
@section('page_title', 'Edit Instructor')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">Update Instructor Information</h3>
                </div>

                <form action="{{ route('instructors.update', $instructor->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        @include('instructors._form')
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Update Instructor
                        </button>

                        <a href="{{ route('instructors.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
