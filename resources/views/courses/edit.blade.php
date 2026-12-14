@extends('layouts.app')

@section('title', 'Edit Course')
@section('page_title', 'Edit Course')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-10">

            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">Update Course Information</h3>
                </div>

                <form action="{{ route('courses.update', $course->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="card-body">

                        @include('courses._form')

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Update Course
                        </button>

                        <a href="{{ route('courses.index') }}"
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